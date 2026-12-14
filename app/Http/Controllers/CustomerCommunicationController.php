<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\HotelSetting;
use App\Models\Reservation;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class CustomerCommunicationController extends Controller
{
    public static function formatWhatsAppPhone(?string $phone): string
    {
        $digits = preg_replace('/[^0-9]/', '', (string) $phone);
        if ($digits === '') {
            return '';
        }
        // Ajouter indicatif Côte d'Ivoire (225) si numéro local à 10 chiffres
        if (strlen($digits) === 10 && !str_starts_with($digits, '225')) {
            return '225' . $digits;
        }
        return $digits;
    }

    public static function buildReservationWhatsAppUrl(Reservation $res, string $type = 'confirmation'): string
    {
        $setting   = HotelSetting::current();
        $hotelName = strtoupper((string) ($setting->hotel_name ?? 'HOTEL MANAGER RESORT'));
        $hotelCity = (string) ($setting->city ?? 'Abidjan');

        $phone = self::formatWhatsAppPhone($res->customer->phone ?? '');
        $ref   = 'RES-' . str_pad($res->id, 5, '0', STR_PAD_LEFT);
        $name  = $res->customer->full_name ?? 'Cher Client';
        $room  = $res->room ? "Chambre {$res->room->number} (" . strtoupper($res->room->type) . ")" : 'Chambre';
        $dIn   = Carbon::parse($res->check_in_date)->format('d/m/Y');
        $dOut  = Carbon::parse($res->check_out_date)->format('d/m/Y');
        $total = number_format((float) $res->total_amount, 0, ',', ' ') . ' F CFA';
        $paid  = number_format((float) $res->deposit_paid, 0, ',', ' ') . ' F CFA';
        $due   = number_format(max(0, (float) $res->total_amount - (float) $res->deposit_paid), 0, ',', ' ') . ' F CFA';

        if ($type === 'reminder') {
            $msg = "Bonjour *{$name}*,\n\n"
                 . "L'équipe de *{$hotelName} ({$hotelCity})* a le plaisir de vous rappeler votre arrivée prévue *demain ({$dIn}) à partir de 14h00*.\n\n"
                 . "📋 *Référence :* {$ref}\n"
                 . "🚪 *Hébergement :* {$room} ({$res->nights} nuit(s) • Départ le {$dOut})\n"
                 . "💰 *Total Séjour :* {$total}\n"
                 . "✅ *Acompte reçu :* {$paid}\n"
                 . "⏳ *Reste à régler à l'arrivée :* {$due}\n\n"
                 . "Nous vous souhaitons un excellent voyage et restons à votre disposition !";
        } else {
            $msg = "Bonjour *{$name}*,\n\n"
                 . "Votre réservation chez *{$hotelName} ({$hotelCity})* est *CONFIRMÉE* ✅\n\n"
                 . "📋 *Référence :* {$ref}\n"
                 . "🚪 *Chambre :* {$room}\n"
                 . "📅 *Séjour :* Du {$dIn} au {$dOut} ({$res->nights} nuit(s))\n"
                 . "💰 *Total Séjour :* {$total}\n"
                 . "✅ *Acompte versé :* {$paid}\n"
                 . "⏳ *Solde à l'arrivée :* {$due}\n\n"
                 . "Merci de votre confiance !";
        }

        return 'https://api.whatsapp.com/send?phone=' . $phone . '&text=' . rawurlencode($msg);
    }

    public function reminders()
    {
        $hotelId  = Auth::user()?->hotel_id;
        $today    = Carbon::today();
        $tomorrow = Carbon::tomorrow();

        $upcomingArrivals = Reservation::with(['customer', 'room'])
            ->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
            ->where('status', 'confirmed')
            ->whereBetween('check_in_date', [$today->toDateString(), Carbon::today()->addDays(7)->toDateString()])
            ->orderBy('check_in_date')
            ->get()
            ->map(function ($res) use ($today, $tomorrow) {
                $checkIn = Carbon::parse($res->check_in_date)->startOfDay();
                $res->is_tomorrow  = $checkIn->equalTo($tomorrow);
                $res->is_today     = $checkIn->equalTo($today);
                $res->whatsapp_url = self::buildReservationWhatsAppUrl($res, $res->is_tomorrow ? 'reminder' : 'confirmation');
                return $res;
            });

        return view('admin.communications.reminders', compact('upcomingArrivals'));
    }

    public function markReminderSent(Request $request, $id)
    {
        $hotelId = Auth::user()?->hotel_id;

        $res = Reservation::with(['customer', 'room'])
            ->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
            ->findOrFail($id);

        $res->update(['reminder_sent_at' => now()]);

        // Envoi automatique par Email si renseigné
        if (!empty($res->customer->email)) {
            try {
                $setting   = HotelSetting::current();
                $hotelName = $setting->hotel_name ?? 'Hotel Manager Resort';
                $ref       = 'RES-' . str_pad($res->id, 5, '0', STR_PAD_LEFT);
                Mail::raw(
                    "Bonjour {$res->customer->full_name},\n\nRappel de votre arrivée à {$hotelName} le "
                    . Carbon::parse($res->check_in_date)->format('d/m/Y')
                    . " (Réf: {$ref}, Chambre {$res->room->number}).\n\nCordialement,\nLa Réception — {$hotelName}.",
                    function ($m) use ($res, $ref, $hotelName) {
                        $m->to($res->customer->email)->subject("[{$hotelName}] Rappel Arrivée Hôtel - Réf {$ref}");
                    }
                );
            } catch (\Throwable $e) {
                // Ignorer si SMTP non configuré en local
            }
        }

        AuditLog::record(
            'RAPPEL_ARRIVEE_CLIENT',
            'Communication Client',
            'RES-' . str_pad($res->id, 5, '0', STR_PAD_LEFT),
            "Rappel J-1 envoyé à " . ($res->customer->full_name ?? 'Client') . " (" . ($res->customer->phone ?? '') . ")."
        );

        return back()->with('success', "Rappel horodaté et journalisé pour " . ($res->customer->full_name ?? 'le client') . ".");
    }
}
