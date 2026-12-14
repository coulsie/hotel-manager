<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class StockController extends Controller
{
    public function index(Request $request)
    {
        $hotelId  = Auth::user()?->hotel_id;
        $category = $request->input('category');
        $onlyLow  = $request->boolean('low_stock');

        $query = DB::table('stock_items')
            ->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
            ->orderBy('category')
            ->orderBy('name');

        if (!empty($category)) {
            $query->where('category', $category);
        }

        if ($onlyLow) {
            $query->whereColumn('current_stock', '<=', 'alert_threshold');
        }

        $items = $query->get();

        // Statistiques globales de l'économat (isolées par hôtel)
        $allItems = DB::table('stock_items')
            ->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
            ->get();

        $totalItems     = $allItems->count();
        $lowStockCount  = $allItems->filter(fn ($i) => $i->current_stock <= $i->alert_threshold)->count();
        $totalValuation = $allItems->sum(fn ($i) => $i->current_stock * $i->unit_cost);

        // 25 derniers mouvements de stock (isolés par hôtel)
        $movements = DB::table('stock_movements')
            ->join('stock_items', 'stock_movements.stock_item_id', '=', 'stock_items.id')
            ->leftJoin('users', 'stock_movements.user_id', '=', 'users.id')
            ->when($hotelId, fn ($q) => $q->where('stock_items.hotel_id', $hotelId))
            ->select(
                'stock_movements.*',
                'stock_items.name as item_name',
                'stock_items.unit as item_unit',
                'users.name as author_name'
            )
            ->orderByDesc('stock_movements.created_at')
            ->limit(25)
            ->get();

        return view('stock.index', compact(
            'items',
            'allItems',
            'movements',
            'category',
            'onlyLow',
            'totalItems',
            'lowStockCount',
            'totalValuation'
        ));
    }

    /**
     * Créer un nouvel article dans le catalogue de l'économat
     */
    public function storeItem(Request $request)
    {
        $hotelId = Auth::user()?->hotel_id ?? 1;

        $validated = $request->validate([
            'category'        => 'required|string|max:50',
            'name'            => 'required|string|max:191',
            'unit'            => 'required|string|max:50',
            'current_stock'   => 'required|numeric|min:0',
            'alert_threshold' => 'required|numeric|min:0',
            'unit_cost'       => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($validated, $hotelId) {
            $itemId = DB::table('stock_items')->insertGetId([
                'hotel_id'        => $hotelId,
                'category'        => $validated['category'],
                'name'            => $validated['name'],
                'unit'            => $validated['unit'],
                'current_stock'   => $validated['current_stock'],
                'alert_threshold' => $validated['alert_threshold'],
                'unit_cost'       => $validated['unit_cost'],
                'created_at'      => now(),
                'updated_at'      => now(),
            ]);

            // Si un stock initial est saisi, on enregistre un mouvement d'entrée initial
            if ($validated['current_stock'] > 0) {
                $movementData = [
                    'stock_item_id' => $itemId,
                    'type'          => 'in',
                    'quantity'      => $validated['current_stock'],
                    'department'    => 'Économat',
                    'reason'        => 'Stock initial à la création',
                    'user_id'       => Auth::id(),
                    'created_at'    => now(),
                    'updated_at'    => now(),
                ];
                if (Schema::hasColumn('stock_movements', 'hotel_id')) {
                    $movementData['hotel_id'] = $hotelId;
                }
                DB::table('stock_movements')->insert($movementData);
            }
        });

        return back()->with('success', "Article '{$validated['name']}' ajouté à l'économat.");
    }

    /**
     * Enregistrer une Entrée (Approvisionnement) ou une Sortie / Perte
     */
    public function storeMovement(Request $request)
    {
        $hotelId = Auth::user()?->hotel_id;

        $validated = $request->validate([
            'stock_item_id' => [
                'required',
                Rule::exists('stock_items', 'id')->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId)),
            ],
            'type'       => 'required|in:in,out,loss',
            'quantity'   => 'required|numeric|min:0.01',
            'department' => 'nullable|string|max:100',
            'reason'     => 'nullable|string|max:255',
        ]);

        $item = DB::table('stock_items')
            ->where('id', $validated['stock_item_id'])
            ->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
            ->firstOrFail();

        // Vérification : empêcher une sortie supérieure au stock disponible
        if (in_array($validated['type'], ['out', 'loss']) && $validated['quantity'] > $item->current_stock) {
            return back()->with('error', "Stock insuffisant pour '{$item->name}' (Disponible : {$item->current_stock} {$item->unit}).");
        }

        DB::transaction(function () use ($validated, $item, $hotelId) {
            $newStock = ($validated['type'] === 'in')
                ? $item->current_stock + $validated['quantity']
                : $item->current_stock - $validated['quantity'];

            DB::table('stock_items')
                ->where('id', $item->id)
                ->update([
                    'current_stock' => $newStock,
                    'updated_at'    => now(),
                ]);

            $movementData = [
                'stock_item_id' => $item->id,
                'type'          => $validated['type'],
                'quantity'      => $validated['quantity'],
                'department'    => $validated['department'] ?? 'Général',
                'reason'        => $validated['reason'] ?? null,
                'user_id'       => Auth::id(),
                'created_at'    => now(),
                'updated_at'    => now(),
            ];
            if (Schema::hasColumn('stock_movements', 'hotel_id')) {
                $movementData['hotel_id'] = $item->hotel_id ?? $hotelId ?? 1;
            }
            DB::table('stock_movements')->insert($movementData);
        });

        $label = $validated['type'] === 'in' ? 'Entrée en stock' : ($validated['type'] === 'out' ? 'Sortie de stock' : 'Perte / Casse');
        \App\Models\AuditLog::record('MOUVEMENT_STOCK', 'Stocks & Économat', $item->name, "{$label} : {$validated['quantity']} {$item->unit} (Service : " . ($validated['department'] ?? 'Général') . ").");

        return back()->with('success', "{$label} enregistrée pour '{$item->name}'.");
    }
}
