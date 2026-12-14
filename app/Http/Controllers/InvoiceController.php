<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Room;
use App\Models\ShowBooking;
use Illuminate\Support\Facades\Auth;

class InvoiceController extends Controller
{
    // 1. Liste des chambres occupées avec encours financier
    public function index()
    {
        $hotelId = Auth::user()?->hotel_id;

        $occupiedRooms = Room::where('status', 'occupied')
            ->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
            ->get();

        return view('billing.index', compact('occupiedRooms'));
    }

    // 2. Génération et affichage de la facture détaillée d'une chambre
    public function showRoomInvoice(Room $room)
    {
        $hotelId = Auth::user()?->hotel_id;
        abort_if($hotelId && (int) $room->hotel_id !== (int) $hotelId, 403);

        // Récupérer les commandes du restaurant facturées sur la chambre
        $orders = Order::where('room_id', $room->id)
            ->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
            ->with('restaurantTable')
            ->get();

        // Récupérer les billets de spectacles imputés sur la chambre
        $showBookings = ShowBooking::where('room_id', $room->id)
            ->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
            ->with('show')
            ->get();

        // Calcul des totaux
        $roomCost        = $room->price_per_night;
        $restaurantTotal = $orders->sum('total_amount');
        $showsTotal      = $showBookings->sum(function ($booking) {
            return $booking->show->ticket_price ?? 0;
        });

        $totalInvoice = $roomCost + $restaurantTotal + $showsTotal;

        return view('billing.room_invoice', compact('room', 'orders', 'showBookings', 'roomCost', 'restaurantTotal', 'showsTotal', 'totalInvoice'));
    }

    // 3. Historique global de tous les paiements enregistrés dans l'hôtel
    public function paymentsHistory()
    {
        $hotelId = Auth::user()?->hotel_id;

        // Récupérer toutes les ventes payées au comptoir ou imputées de CET hôtel
        $restaurantOrders = Order::with(['restaurantTable', 'room'])
            ->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
            ->orderBy('created_at', 'desc')
            ->get();

        return view('billing.payments', compact('restaurantOrders'));
    }
}
