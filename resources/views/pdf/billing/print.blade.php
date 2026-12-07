<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Reçu N° {{ $billing->receipt_number }}</title>
    <style>
        body { font-family: 'Courier New', Courier, monospace; font-size: 14px; padding: 20px; }
        .ticket { width: 80mm; margin: 0 auto; } /* Format ticket de caisse standard */
        .text-end { text-align: right; }
        .text-center { text-align: center; }
        hr { border-top: 1px dashed #000; }
    </style>
</head>
<body>
     @php
        $setting = $hotelSetting ?? \App\Models\HotelSetting::current();
    @endphp
    <div class="ticket">
        @if(!empty($setting->logo_url))
            <div class="text-center" style="margin-bottom: 6px;">
                <img src="{{ $setting->logo_url }}" alt="Logo" style="max-height: 55px; max-width: 160px; object-fit: contain;">
            </div>
        @endif
        <h2 class="text-center" style="margin: 2px 0;">{{ strtoupper($setting->hotel_name ?? 'HOTEL MANAGER') }}</h2>
        <p class="text-center" style="margin: 2px 0; font-size: 12px;">
            {{ $setting->address ?? "Abidjan, Côte d'Ivoire" }}
            @if(!empty($setting->phones))
                <br>Tél : {{ implode(' / ', $setting->phones) }}
            @endif
            @if($setting->ncc || $setting->rccm)
                <br>{{ $setting->ncc ? 'NCC: ' . $setting->ncc : '' }}{{ ($setting->ncc && $setting->rccm) ? ' • ' : '' }}{{ $setting->rccm ? 'RCCM: ' . $setting->rccm : '' }}
            @endif
        </p>
        <hr>
        <p><strong>RECU N° :</strong> {{ $billing->receipt_number }}</p>
        <p><strong>Date :</strong> {{ $billing->created_at ? $billing->created_at->format('d/m/Y H:i') : now()->format('d/m/Y H:i') }}</p>
        <p><strong>Règlement :</strong> {{ strtoupper(str_replace('_', ' ', $billing->payment_method)) }}</p>
        <hr>
        @php
           
            // 1. Libellé lisible de la prestation
            $prestationLabel = match ($billing->service_type) {
                'room_booking', 'reservation_deposit' => 'Hébergement Chambre',
                'restaurant'                          => 'Restauration & Bar',
                'pressing'                            => 'Pressing & Blanchisserie',
                'car_wash'                            => 'Lavage Auto',
                'show_ticket'                         => 'Billetterie Spectacle',
                'coworking'                           => 'Espace Coworking',
                'seminaire'                           => 'Salle de Séminaire',
                'reunion'                             => 'Salle de Réunion',
                default                               => ucfirst(str_replace('_', ' ', (string) $billing->service_type)),
            };

            if ($billing->room) {
                $prestationLabel .= " — Ch. {$billing->room->number}";
            } elseif ($billing->eventTicket && $billing->eventTicket->event) {
                $prestationLabel .= " — {$billing->eventTicket->event->title}";
            }

            $clientName  = null;
            $totalCost   = (float) $billing->amount_paid;
            $alreadyPaid = (float) $billing->amount_paid;
            $remaining   = 0;

            // CAS A : Hébergement / Chambre
            if ($billing->room_id && in_array($billing->service_type, ['room_booking', 'reservation_deposit'])) {
                $matchingReservation = \App\Models\Reservation::with('customer')
                    ->where('room_id', $billing->room_id)
                    ->where(function ($q) use ($billing) {
                        $q->whereBetween('created_at', [
                            \Carbon\Carbon::parse($billing->created_at)->subMinutes(5),
                            \Carbon\Carbon::parse($billing->created_at)->addMinutes(5),
                        ])->orWhere(function ($sub) use ($billing) {
                            $sub->where('deposit_paid', (float) $billing->amount_paid)
                                ->where('status', '!=', 'cancelled');
                        });
                    })
                    ->latest('id')
                    ->first();

                if ($matchingReservation && ($billing->service_type === 'reservation_deposit' || $matchingReservation->status === 'confirmed')) {
                    $custName   = $matchingReservation->customer->full_name ?? '';
                    $custPhone  = $matchingReservation->customer->phone ?? '';
                    $clientName = trim($custName . ($custPhone ? " ({$custPhone})" : ''));

                    $dIn  = \Carbon\Carbon::parse($matchingReservation->check_in_date)->format('d/m/Y');
                    $dOut = \Carbon\Carbon::parse($matchingReservation->check_out_date)->format('d/m/Y');

                    $prestationLabel = "Arrhes Réservation Ch. {$billing->room->number} ({$matchingReservation->nights} nuit" . ($matchingReservation->nights > 1 ? 's' : '') . ") - Du {$dIn} au {$dOut}";
                    $totalCost       = (float) $matchingReservation->total_amount;
                    $alreadyPaid     = (float) $billing->amount_paid;
                    $remaining       = max(0, $totalCost - $alreadyPaid);
                } else {
                    $activeReservation = \App\Models\Reservation::where('room_id', $billing->room_id)
                        ->whereIn('status', ['checked_in', 'completed'])
                        ->whereDate('check_in_date', '<=', $billing->created_at)
                        ->latest('id')
                        ->first();

                    $activeCard = \Illuminate\Support\Facades\DB::table('magnetic_cards')
                        ->where('room_id', $billing->room_id)
                        ->where('created_at', '<=', \Carbon\Carbon::parse($billing->created_at)->addMinutes(5))
                        ->latest('id')
                        ->first();

                    $days = $activeReservation
                        ? (int) $activeReservation->nights
                        : ($activeCard ? (int) ($activeCard->duration_days ?? 1) : 1);

                    $stayStart = $activeReservation
                        ? \Carbon\Carbon::parse($activeReservation->created_at)->subSeconds(5)
                        : ($activeCard ? \Carbon\Carbon::parse($activeCard->created_at)->subSeconds(5) : \Carbon\Carbon::parse($billing->created_at)->startOfDay());

                    $roomBaseCost = ($billing->room ? (float) $billing->room->price_per_night : 0) * $days;

                    $ordersCost = \App\Models\Order::where('room_id', $billing->room_id)
                        ->whereBetween('created_at', [$stayStart, $billing->created_at])
                        ->sum('total_amount');

                    $extrasCost = \App\Models\ExtraService::where('room_id', $billing->room_id)
                        ->whereBetween('created_at', [$stayStart, $billing->created_at])
                        ->sum('total_amount');

                    $activitiesCost = \Illuminate\Support\Facades\DB::table('activity_bookings')
                        ->where('room_id', $billing->room_id)
                        ->whereBetween('created_at', [$stayStart, $billing->created_at])
                        ->sum('total_amount');

                    $spacesCost = \Illuminate\Support\Facades\DB::table('space_bookings')
                        ->where('room_id', $billing->room_id)
                        ->where('status', '!=', 'cancelled')
                        ->whereBetween('created_at', [$stayStart, $billing->created_at])
                        ->sum('total_amount');

                    $totalCost = $roomBaseCost + $ordersCost + $extrasCost + $activitiesCost + $spacesCost;

                    $alreadyPaid = \App\Models\Billing::where('room_id', $billing->room_id)
                        ->whereIn('service_type', ['room_booking', 'reservation_deposit'])
                        ->where('status', 'completed')
                        ->whereBetween('created_at', [$stayStart, $billing->created_at])
                        ->sum('amount_paid');

                    $remaining = max(0, $totalCost - $alreadyPaid);
                }
            }
            // CAS B : Conférence, Séminaire, Réunion ou Coworking
            elseif (in_array($billing->service_type, ['coworking', 'seminaire', 'reunion', 'conference'])) {
                $sb = $billing->spaceBooking;

                // Secours pour les anciens reçus créés avant l'ajout de space_booking_id
                if (!$sb) {
                    $sb = \App\Models\SpaceBooking::with('space')
                        ->whereNull('room_id')
                        ->where('amount_paid', (float) $billing->amount_paid)
                        ->whereDate('created_at', \Carbon\Carbon::parse($billing->created_at)->toDateString())
                        ->first();
                }

                if ($sb) {
                    $spaceName       = $sb->space->name ?? 'Espace Pro';
                    $prestationLabel = "{$spaceName} (" . ucfirst($billing->service_type) . ")";
                    $clientName      = $sb->client_name;
                    $totalCost       = (float) $sb->total_amount;
                    $alreadyPaid     = (float) $sb->amount_paid;
                    $remaining       = max(0, $totalCost - $alreadyPaid);
                }
            }
            // CAS C : Commande Restaurant
            elseif ($billing->order_id && $billing->order) {
                $totalCost   = (float) $billing->order->total_amount;
                $alreadyPaid = (float) $billing->amount_paid;
                $remaining   = max(0, $totalCost - $alreadyPaid);
            }
        @endphp

        @if($clientName)
            <p><strong>Client :</strong> {{ $clientName }}</p>
        @endif
        <p><strong>Prestation :</strong> {{ $prestationLabel }}</p>

        <hr>
        <table style="width: 100%;">
            <tr>
                <td><strong>Coût Total :</strong></td>
                <td class="text-end">{{ number_format($totalCost, 0, ',', ' ') }} F CFA</td>
            </tr>
            <tr>
                <td style="color: green;"><strong>Montant Perçu :</strong></td>
                <td class="text-end" style="color: green;"><strong>{{ number_format($billing->amount_paid, 0, ',', ' ') }} F CFA</strong></td>
            </tr>
            @if($alreadyPaid > $billing->amount_paid)
            <tr>
                <td><strong>Total déjà réglé :</strong></td>
                <td class="text-end">{{ number_format($alreadyPaid, 0, ',', ' ') }} F CFA</td>
            </tr>
            @endif
            <tr>
                <td style="color: red;"><strong>Reste à payer :</strong></td>
                <td class="text-end" style="color: red;">{{ number_format($remaining, 0, ',', ' ') }} F CFA</td>
            </tr>
        </table>
        <hr>
        <p class="text-center fw-bold">Merci de votre visite !</p>
    </div>

    <script>
        window.addEventListener('DOMContentLoaded', () => {
            window.print();
        });
    </script>
</body>
</html>
