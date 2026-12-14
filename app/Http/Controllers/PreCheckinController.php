<?php

namespace App\Http\Controllers;

use App\Models\HotelSetting;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PreCheckinController extends Controller
{
    /**
     * Génère un lien unique de pré-check-in pour une réservation et redirige vers WhatsApp (ou copie le lien).
     */
    public function sendWhatsAppLink(int $reservationId)
    {
        $hotelId = Auth::user()?->hotel_id;

        $reservation = Reservation::with(['customer', 'room'])
            ->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
            ->findOrFail($reservationId);

        if (empty($reservation->pre_checkin_token)) {
            $reservation->pre_checkin_token = Str::random(40);
            $reservation->save();
        }

        $link      = route('pre_checkin.show', $reservation->pre_checkin_token);
        $hotelName = HotelSetting::current()?->hotel_name ?? 'Hotel Manager Resort';
        $guestName = $reservation->customer->full_name;
        $checkIn   = $reservation->check_in_date->format('d/m/Y');

        $message = "Bonjour {$guestName},\n\n"
            . "Nous avons le plaisir de vous accueillir prochainement à *{$hotelName}* (Arrivée le {$checkIn} — Chambre {$reservation->room->number}).\n\n"
            . "Pour gagner du temps à la réception (check-in express en 30 sec), merci de compléter votre *Pré-Check-in Digital* et scanner votre CNI/Passeport via ce lien sécurisé :\n"
            . "{$link}\n\n"
            . "À très bientôt !\nLa Réception — {$hotelName}";

        $rawPhone = preg_replace('/[^0-9]/', '', (string) $reservation->customer->phone);
        if (strlen($rawPhone) === 10) {
            $rawPhone = '225' . $rawPhone;
        }

        if (!empty($rawPhone)) {
            $waUrl = 'https://whatsapp.com' . $rawPhone . '&text=' . rawurlencode($message);
            return redirect()->away($waUrl);
        }

        return back()->with('success', "Lien de pré-check-in généré : {$link}");
    }

    /**
     * Formulaire public mobile-first de Pré-Check-in + Scan OCR (CNI / Passeport).
     */
    public function show(string $token)
    {
        $reservation = Reservation::withoutGlobalScope('hotel')
            ->with([
                'customer' => fn ($q) => $q->withoutGlobalScope('hotel'),
                'room'     => fn ($q) => $q->withoutGlobalScope('hotel'),
            ])
            ->where('pre_checkin_token', $token)
            ->firstOrFail();

        $setting = HotelSetting::withoutGlobalScope('hotel')
            ->where('hotel_id', $reservation->hotel_id)
            ->first() ?? HotelSetting::current();

        return view('public.pre_checkin', compact('reservation', 'setting'));
    }

    /**
     * Enregistrement des données vérifiées + photos recto/verso de la pièce d'identité.
     */
    public function submit(Request $request, string $token)
    {
        $reservation = Reservation::withoutGlobalScope('hotel')
            ->with([
                'customer' => fn ($q) => $q->withoutGlobalScope('hotel'),
                'room'     => fn ($q) => $q->withoutGlobalScope('hotel'),
            ])
            ->where('pre_checkin_token', $token)
            ->firstOrFail();

        $validated = $request->validate([
            'full_name'              => 'required|string|max:191',
            'nationality'            => 'required|string|max:100',
            'id_type'                => 'required|in:CNI,Passeport,Permis,Attestation',
            'id_card_number'         => 'required|string|max:100',
            'address'                => 'nullable|string|max:255',
            'provenance'             => 'required|string|max:191',
            'destination'            => 'required|string|max:191',
            'estimated_arrival_time' => 'nullable|string|max:10',
            'preferences'            => 'nullable|string|max:500',
            'id_front'               => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf|max:5120',
            'id_back'                => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf|max:5120',
        ]);

        DB::transaction(function () use ($request, $validated, $reservation) {
            $customer = $reservation->customer;

            $frontPath = $customer->id_front_path;
            $backPath  = $customer->id_back_path;

            if ($request->hasFile('id_front')) {
                $frontPath = $request->file('id_front')->store('id-scans', 'public');
            }
            if ($request->hasFile('id_back')) {
                $backPath = $request->file('id_back')->store('id-scans', 'public');
            }

            $customer->update([
                'full_name'      => strtoupper(trim($validated['full_name'])),
                'nationality'    => trim($validated['nationality']),
                'id_type'        => $validated['id_type'],
                'id_card_number' => strtoupper(trim($validated['id_card_number'])),
                'address'        => $validated['address'] ?? $customer->address,
                'preferences'    => $validated['preferences'] ?? $customer->preferences,
                'id_front_path'  => $frontPath,
                'id_back_path'   => $backPath,
            ]);

            $reservation->update([
                'provenance'             => trim($validated['provenance']),
                'destination'            => trim($validated['destination']),
                'estimated_arrival_time' => $validated['estimated_arrival_time'] ?? null,
                'pre_checked_in_at'      => now(),
            ]);
        });

        return back()->with('success', 'Votre Pré-Check-in Digital est validé ! Votre Fiche de Police est prête pour un accueil express à la réception.');
    }
}
