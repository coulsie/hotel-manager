<?php

namespace App\Console\Commands;

use App\Models\HotelSetting;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CleanupExpiredTickets extends Command
{
    protected $signature = 'tickets:cleanup {--days= : Forcer un délai précis en jours (0, 2, 14...)}';
    protected $description = 'Archive les événements terminés et purge les billets expirés selon le délai configuré';

    public function handle(): int
    {
        $setting = HotelSetting::current();
        $days = $this->option('days') !== null
            ? (int) $this->option('days')
            : (int) ($setting->ticket_retention_days ?? 2);

        $cutoffDate = now()->subDays($days);

        // 1. Récupérer les événements terminés avant la date limite
        $expiredEventIds = DB::table('events')
            ->where('performance_date', '<', $cutoffDate)
            ->pluck('id');

        if ($expiredEventIds->isEmpty()) {
            $this->info("Aucun concert expiré à traiter (délai : {$days} jour(s)).");
            return self::SUCCESS;
        }

        // 2. Archiver les événements passés (les masque de la billetterie active et du scanner)
        $archivedEvents = DB::table('events')
            ->whereIn('id', $expiredEventIds)
            ->where('is_archived', false)
            ->update([
                'is_archived' => true,
                'updated_at'  => now(),
            ]);

        // 3. Purger les réservations de spectacle soldées (ne jamais supprimer une dette chambre non payée)
        $deletedShowBookings = 0;
        if (Schema::hasTable('show_bookings')) {
            $deletedShowBookings = DB::table('show_bookings')
                ->whereIn('event_id', $expiredEventIds)
                ->where('status', '!=', 'charged_to_room')
                ->delete();
        }

        // 4. Purger les billets individuels scannables (issued_tickets) et les grilles tarifaires (event_tickets)
        $deletedIssuedTickets = 0;
        $deletedEventTickets  = 0;

        if (Schema::hasTable('event_tickets')) {
            $ticketIds = DB::table('event_tickets')
                ->whereIn('event_id', $expiredEventIds)
                ->pluck('id');

            if ($ticketIds->isNotEmpty()) {
                if (Schema::hasTable('issued_tickets')) {
                    $deletedIssuedTickets = DB::table('issued_tickets')
                        ->whereIn('event_ticket_id', $ticketIds)
                        ->delete();
                }

                // Détacher la référence sur billings pour conserver le reçu financier dans le Grand Livre
                DB::table('billings')
                    ->whereIn('event_ticket_id', $ticketIds)
                    ->update(['event_ticket_id' => null]);

                $deletedEventTickets = DB::table('event_tickets')
                    ->whereIn('id', $ticketIds)
                    ->delete();
            }
        }

        $this->info("Archivage & purge ({$days}j) : {$archivedEvents} concert(s) archivé(s), {$deletedIssuedTickets} billet(s) QR, {$deletedShowBookings} réservation(s) et {$deletedEventTickets} tarif(s) supprimés.");

        return self::SUCCESS;
    }
}
