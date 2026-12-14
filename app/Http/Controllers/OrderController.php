<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use App\Models\RestaurantTable;
use App\Models\Room;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    /**
     * Affiche le formulaire de prise de commande (Restaurant / Bar) avec disponibilité stock.
     */
       public function create()
    {
        $hotelId = \Illuminate\Support\Facades\Auth::user()?->hotel_id;

        $menuItems = MenuItem::where('is_available', true)
            ->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
            ->get();

        // Charger les fiches techniques (ingrédients) filtrées par hôtel
        $recipes = DB::table('menu_item_ingredients')
            ->join('stock_items', 'menu_item_ingredients.stock_item_id', '=', 'stock_items.id')
            ->when($hotelId, fn ($q) => $q->where('stock_items.hotel_id', $hotelId))
            ->select(
                'menu_item_ingredients.menu_item_id',
                'menu_item_ingredients.quantity_required',
                'stock_items.name as ingredient_name',
                'stock_items.unit',
                'stock_items.current_stock'
            )
            ->get()
            ->groupBy('menu_item_id');

        foreach ($menuItems as $item) {
            $itemRecipes = $recipes->get($item->id, collect());
            if ($itemRecipes->isEmpty()) {
                $item->max_portions = null;
            } else {
                $item->max_portions = $itemRecipes->map(function ($r) {
                    return $r->quantity_required > 0
                        ? (int) floor((float) $r->current_stock / (float) $r->quantity_required)
                        : 9999;
                })->min();
            }
        }

        $tables = RestaurantTable::when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))->get();
        $rooms  = Room::where('status', 'occupied')
            ->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
            ->get();

        return view('orders.create', compact('menuItems', 'tables', 'rooms'));
    }

    public function destroyMenuItem(MenuItem $menuItem)
    {
        $itemName = $menuItem->name;
        DB::table('menu_item_ingredients')->where('menu_item_id', $menuItem->id)->delete();
        $menuItem->delete();

        return redirect()->route('admin.menu.create')
            ->with('success', "L'article \"{$itemName}\" a été supprimé du menu.");
    }

    /**
     * Enregistre la commande en base de données et déstocke automatiquement les ingrédients.
     */
       /**
     * Enregistre la commande en base de données et déstocke automatiquement les ingrédients.
     */
    public function store(Request $request)
    {
        $hotelId = \Illuminate\Support\Facades\Auth::user()?->hotel_id;

        $request->validate([
            'restaurant_table_id' => [
                'required',
                \Illuminate\Validation\Rule::exists('restaurant_tables', 'id')->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId)),
            ],
            'payment_method'      => 'required|string',
            'room_id'             => [
                'required_if:payment_method,room',
                'nullable',
                \Illuminate\Validation\Rule::exists('rooms', 'id')->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId)),
            ],
            'items'               => 'required|array|min:1',
            'items.*.id'          => 'required|exists:menu_items,id',
            'items.*.quantity'    => 'required|integer|min:0',
        ]);

        // Filtrer uniquement les articles avec une quantité > 0
        $filteredItems = array_filter($request->items, function ($item) {
            return isset($item['quantity']) && (int) $item['quantity'] > 0;
        });

        if (empty($filteredItems)) {
            return back()
                ->withErrors(['items' => 'Veuillez sélectionner au moins un article avec une quantité supérieure à zéro.'])
                ->withInput();
        }

        // 1. Calculer le besoin cumulé en ingrédients sur l'ensemble de la commande
        $requiredIngredients = []; // [stock_item_id => ['qty' => float, 'dishes' => []]]

        foreach ($filteredItems as $itemData) {
            $qtyOrdered = (int) $itemData['quantity'];
            $menuItem   = MenuItem::when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
                ->findOrFail($itemData['id']);

            $ingredients = DB::table('menu_item_ingredients')
                ->where('menu_item_id', $menuItem->id)
                ->get();

            foreach ($ingredients as $ing) {
                $stockId = $ing->stock_item_id;
                $needed  = (float) $ing->quantity_required * $qtyOrdered;

                if (!isset($requiredIngredients[$stockId])) {
                    $requiredIngredients[$stockId] = [
                        'qty'    => 0,
                        'dishes' => [],
                    ];
                }
                $requiredIngredients[$stockId]['qty'] += $needed;
                $requiredIngredients[$stockId]['dishes'][] = "{$qtyOrdered}x {$menuItem->name}";
            }
        }

        // 2. Vérifier que le stock est suffisant pour tous les ingrédients requis
        foreach ($requiredIngredients as $stockId => $needData) {
            $stockItem = DB::table('stock_items')
                ->where('id', $stockId)
                ->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
                ->first();
            if ($stockItem && (float) $stockItem->current_stock < $needData['qty']) {
                return back()
                    ->withErrors([
                        'items' => "Stock insuffisant pour l'ingrédient « {$stockItem->name} » : besoin de {$needData['qty']} {$stockItem->unit} (" . implode(', ', array_unique($needData['dishes'])) . "), disponible : {$stockItem->current_stock} {$stockItem->unit}."
                    ])
                    ->withInput();
            }
        }

        // 3. Transaction SQL : Création de la commande + Déstockage automatique + Traçabilité
        $order = DB::transaction(function () use ($request, $filteredItems, $requiredIngredients, $hotelId) {
            $createdOrder = Order::create([
                'hotel_id'            => $hotelId ?? 1,
                'restaurant_table_id' => $request->restaurant_table_id,
                'room_id'             => $request->payment_method === 'room' ? $request->room_id : null,
                'status'              => $request->payment_method === 'room' ? 'charged_to_room' : 'pending',
                'total_amount'        => 0,
            ]);

            $totalAmount = 0;

            foreach ($filteredItems as $itemData) {
                $menuItem  = MenuItem::find($itemData['id']);
                $qty       = (int) $itemData['quantity'];
                $linePrice = $menuItem->price * $qty;
                $totalAmount += $linePrice;

                OrderItem::create([
                    'order_id'       => $createdOrder->id,
                    'menu_item_id'   => $menuItem->id,
                    'quantity'       => $qty,
                    'price_at_order' => $menuItem->price,
                ]);
            }

            $createdOrder->update(['total_amount' => $totalAmount]);

            // Déduction automatique du stock et inscription dans stock_movements
            foreach ($requiredIngredients as $stockId => $needData) {
                $stockItem = DB::table('stock_items')
                    ->where('id', $stockId)
                    ->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
                    ->lockForUpdate()
                    ->first();
                if ($stockItem) {
                    $newStock = max(0, (float) $stockItem->current_stock - $needData['qty']);

                    DB::table('stock_items')
                        ->where('id', $stockId)
                        ->update([
                            'current_stock' => $newStock,
                            'updated_at'    => now(),
                        ]);

                    $movementData = [
                        'stock_item_id' => $stockId,
                        'type'          => 'out',
                        'quantity'      => $needData['qty'],
                        'department'    => 'Restauration & Bar',
                        'reason'        => "Commande #{$createdOrder->id} (" . implode(', ', array_unique($needData['dishes'])) . ")",
                        'user_id'       => Auth::id(),
                        'created_at'    => now(),
                        'updated_at'    => now(),
                    ];
                    if (\Illuminate\Support\Facades\Schema::hasColumn('stock_movements', 'hotel_id')) {
                        $movementData['hotel_id'] = $hotelId ?? 1;
                    }
                    DB::table('stock_movements')->insert($movementData);
                }
            }

            return $createdOrder;
        });

        $msg = "Commande enregistrée et stock mis à jour ! Montant Total : " . number_format($order->total_amount, 0, ',', ' ') . " F.";
        if ($order->status === 'charged_to_room') {
            $room = Room::when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))->find($request->room_id);
            if ($room) {
                $msg .= " Le montant a été ajouté à la note de la chambre {$room->number}.";
            }
        }

        return redirect()->route('orders.create')
            ->with('success', $msg)
            ->with('order_id', $order->id);
    }

    /**
     * Affiche le reçu d'une commande.
     */
      public function showReceipt(Order $order)
    {
        $hotelId = \Illuminate\Support\Facades\Auth::user()?->hotel_id;
        abort_if($hotelId && (int) $order->hotel_id !== (int) $hotelId, 403);

        $order->load(['restaurantTable']);
        $orderItems = OrderItem::where('order_id', $order->id)->with('menuItem')->get();
        $room = $order->room_id ? Room::when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))->find($order->room_id) : null;

        $billing = \App\Models\Billing::with('invoice')
            ->where('order_id', $order->id)
            ->where('status', 'completed')
            ->latest()
            ->first();

        return view('orders.receipt', compact('order', 'orderItems', 'room', 'billing'));
    }

    /**
     * Affiche le formulaire d'administration du menu, les fiches techniques et les articles existants.
     */
    public function createMenuItem()
    {
        $hotelId = \Illuminate\Support\Facades\Auth::user()?->hotel_id;

        $menuItems = MenuItem::when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
            ->orderBy('location_type')
            ->orderBy('name')
            ->get();

        $stockItems = DB::table('stock_items')
            ->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
            ->orderBy('category')
            ->orderBy('name')
            ->get();

        $recipesByMenu = DB::table('menu_item_ingredients')
            ->join('stock_items', 'menu_item_ingredients.stock_item_id', '=', 'stock_items.id')
            ->when($hotelId, fn ($q) => $q->where('stock_items.hotel_id', $hotelId))
            ->select(
                'menu_item_ingredients.*',
                'stock_items.name as ingredient_name',
                'stock_items.unit',
                'stock_items.unit_cost',
                'stock_items.current_stock'
            )
            ->get()
            ->groupBy('menu_item_id');

        return view('admin.menu.create', compact('menuItems', 'stockItems', 'recipesByMenu'));
    }

    /**
     * Enregistre un nouvel article dans le menu (Restaurant ou Bar Piscine) avec sa recette optionnelle.
     */
    public function storeMenuItem(Request $request)
    {
        $hotelId = \Illuminate\Support\Facades\Auth::user()?->hotel_id;

        $validated = $request->validate([
            'name'                    => 'required|string|max:191',
            'description'             => 'nullable|string',
            'price'                   => 'required|numeric|min:0',
            'location_type'           => 'required|string|in:restaurant,bar_piscine',
            'ingredients'             => 'nullable|array',
            'ingredients.*.stock_id'  => 'nullable|exists:stock_items,id',
            'ingredients.*.quantity'  => 'nullable|numeric|min:0.001',
        ]);

        $validated['is_available'] = $request->has('is_available') ? (bool) $request->is_available : true;

        DB::transaction(function () use ($validated, $request, $hotelId) {
            $menuItem = MenuItem::create([
                'hotel_id'      => $hotelId ?? 1,
                'name'          => $validated['name'],
                'description'   => $validated['description'] ?? null,
                'price'         => $validated['price'],
                'location_type' => $validated['location_type'],
                'is_available'  => $validated['is_available'],
            ]);

            $this->saveRecipeRows($menuItem->id, $request->input('ingredients', []));
        });

        return redirect()->route('admin.menu.create')
            ->with('success', "L'article \"{$validated['name']}\" et sa fiche technique ont été ajoutés au menu.");
    }

    public function updateMenuItem(Request $request, MenuItem $menuItem)
    {
        $hotelId = \Illuminate\Support\Facades\Auth::user()?->hotel_id;
        abort_if($hotelId && (int) $menuItem->hotel_id !== (int) $hotelId, 403);

        $validated = $request->validate([
            'name'          => 'required|string|max:191',
            'location_type' => 'required|string|in:restaurant,bar_piscine',
            'price'         => 'required|numeric|min:0',
            'is_available'  => 'required|boolean',
        ]);

        $menuItem->update($validated);

        return redirect()->route('admin.menu.create')
            ->with('success', "L'article \"{$menuItem->name}\" a été mis à jour.");
    }

    /**
     * Met à jour la fiche technique (ingrédients & quantités) d'un plat existant.
     */
    public function syncRecipe(Request $request, MenuItem $menuItem)
    {
        $hotelId = \Illuminate\Support\Facades\Auth::user()?->hotel_id;
        abort_if($hotelId && (int) $menuItem->hotel_id !== (int) $hotelId, 403);

        $request->validate([
            'ingredients'            => 'nullable|array',
            'ingredients.*.stock_id' => 'nullable|exists:stock_items,id',
            'ingredients.*.quantity' => 'nullable|numeric|min:0.001',
        ]);

        DB::transaction(function () use ($menuItem, $request) {
            DB::table('menu_item_ingredients')->where('menu_item_id', $menuItem->id)->delete();
            $this->saveRecipeRows($menuItem->id, $request->input('ingredients', []));
        });

        return redirect()->route('admin.menu.create')
            ->with('success', "Fiche technique enregistrée pour « {$menuItem->name} ».");
    }

    protected function saveRecipeRows(int $menuItemId, array $rows): void
    {
        $merged = [];
        foreach ($rows as $row) {
            $stockId = (int) ($row['stock_id'] ?? 0);
            $qty     = (float) ($row['quantity'] ?? 0);
            if ($stockId > 0 && $qty > 0) {
                $merged[$stockId] = ($merged[$stockId] ?? 0) + $qty;
            }
        }

        foreach ($merged as $stockId => $totalQty) {
            DB::table('menu_item_ingredients')->insert([
                'menu_item_id'      => $menuItemId,
                'stock_item_id'     => $stockId,
                'quantity_required' => $totalQty,
                'created_at'        => now(),
                'updated_at'        => now(),
            ]);
        }
    }

}
