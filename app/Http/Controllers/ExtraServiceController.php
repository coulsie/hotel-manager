<?php

namespace App\Http\Controllers;

use App\Models\Billing;
use App\Models\ExtraService;
use App\Models\Room;
use App\Models\ServiceCatalog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ExtraServiceController extends Controller
{
    public function index()
    {
        $hotelId = Auth::user()?->hotel_id;

        $catalogs = ServiceCatalog::where('is_active', true)
            ->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
            ->orderBy('category')
            ->orderBy('name')
            ->get();

        $occupiedRooms = Room::where('status', 'occupied')
            ->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
            ->get();

        $services = ExtraService::with('room')
            ->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
            ->latest()
            ->get();

        return view('services.index', compact('catalogs', 'occupiedRooms', 'services'));
    }

    // =========================================================================
    // GESTION DU CATALOGUE (GRILLE TARIFAIRE PRESSING & LAVAGE AUTO)
    // =========================================================================

    public function storeCatalog(Request $request)
    {
        $hotelId = Auth::user()?->hotel_id ?? 1;

        $request->validate([
            'category' => 'required|in:pressing,car_wash',
            'name'     => 'required|string|max:191',
            'price'    => 'required|numeric|min:0',
        ]);

        ServiceCatalog::create([
            'hotel_id'  => $hotelId,
            'category'  => $request->category,
            'name'      => $request->name,
            'price'     => $request->price,
            'is_active' => true,
        ]);

        return redirect()->back()->with('success', "Prestation « {$request->name} » ajoutée à la grille tarifaire.");
    }

    public function updateCatalog(Request $request, ServiceCatalog $catalog)
    {
        $hotelId = Auth::user()?->hotel_id;
        abort_if($hotelId && (int) $catalog->hotel_id !== (int) $hotelId, 403);

        $request->validate([
            'category' => 'required|in:pressing,car_wash',
            'name'     => 'required|string|max:191',
            'price'    => 'required|numeric|min:0',
        ]);

        $catalog->update([
            'category' => $request->category,
            'name'     => $request->name,
            'price'    => $request->price,
        ]);

        return redirect()->back()->with('success', "Tarif mis à jour pour « {$catalog->name} ».");
    }

    public function destroyCatalog(ServiceCatalog $catalog)
    {
        $hotelId = Auth::user()?->hotel_id;
        abort_if($hotelId && (int) $catalog->hotel_id !== (int) $hotelId, 403);

        $catalog->update(['is_active' => false]);

        return redirect()->back()->with('success', "La prestation « {$catalog->name} » a été retirée du catalogue actif.");
    }

    // =========================================================================
    // GESTION DES COMMANDES & PRESTATIONS (EXTÉRIEURS & CHAMBRES)
    // =========================================================================

    public function store(Request $request)
    {
        $hotelId = Auth::user()?->hotel_id;

        $request->validate([
            'catalog_id' => [
                'required',
                Rule::exists('service_catalogs', 'id')->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId)),
            ],
            'quantity'    => 'required|integer|min:1',
            'client_type' => 'required|in:external,room',
            'room_id'     => [
                'required_if:client_type,room',
                'nullable',
                Rule::exists('rooms', 'id')->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId)),
            ],
            'customer_name'  => 'required_if:client_type,external|nullable|string|max:191',
            'pay_now'        => 'nullable|boolean',
            'payment_method' => 'nullable|string',
        ]);

        $item = ServiceCatalog::when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
            ->findOrFail($request->catalog_id);

        $targetHotelId = $item->hotel_id ?? $hotelId ?? 1;
        $qty           = (int) $request->quantity;
        $total         = $item->price * $qty;

        $isRoom = ($request->client_type === 'room');
        $payNow = (!$isRoom && $request->boolean('pay_now'));

        ExtraService::create([
            'hotel_id'       => $targetHotelId,
            'category'       => $item->category,
            'service_name'   => $item->name,
            'quantity'       => $qty,
            'unit_price'     => $item->price,
            'total_amount'   => $total,
            'room_id'        => $isRoom ? $request->room_id : null,
            'customer_name'  => $request->customer_name,
            'work_status'    => 'pending',
            'payment_status' => $payNow ? 'paid' : 'unpaid',
        ]);

        if ($payNow) {
            $billing = Billing::create([
                'hotel_id'       => $targetHotelId,
                'receipt_number' => Billing::generateReceiptNumber(),
                'room_id'        => null,
                'service_type'   => $item->category,
                'amount_paid'    => $total,
                'payment_method' => $request->input('payment_method', 'cash'),
                'status'         => 'completed',
            ]);

            return redirect()->back()->with('success', "Prestation enregistrée et encaissée (Reçu n° {$billing->receipt_number}).");
        }

        return redirect()->back()->with('success', "Prestation enregistrée ! " . ($isRoom ? "Montant ajouté à la note de chambre." : "Règlement prévu au retrait."));
    }

    public function markReady(ExtraService $service)
    {
        $hotelId = Auth::user()?->hotel_id;
        abort_if($hotelId && (int) $service->hotel_id !== (int) $hotelId, 403);

        $service->update(['work_status' => 'ready']);
        return redirect()->back()->with('success', "Prestation marquée comme prête.");
    }

    public function payExternal(Request $request, ExtraService $service)
    {
        $hotelId = Auth::user()?->hotel_id;
        abort_if($hotelId && (int) $service->hotel_id !== (int) $hotelId, 403);

        if ($service->payment_status === 'paid') {
            return redirect()->back()->with('error', "Cette prestation est déjà soldée.");
        }

        $billing = Billing::create([
            'hotel_id'       => $service->hotel_id ?? $hotelId ?? 1,
            'receipt_number' => Billing::generateReceiptNumber(),
            'room_id'        => $service->room_id,
            'service_type'   => $service->category,
            'amount_paid'    => $service->total_amount,
            'payment_method' => $request->input('payment_method', 'cash'),
            'status'         => 'completed',
        ]);

        $service->update(['payment_status' => 'paid']);

        return redirect()->back()->with('success', "Encaissement validé ! Reçu émis : n° {$billing->receipt_number}");
    }
}
