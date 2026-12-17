<?php

namespace App\Console\Commands;

use App\Models\HotelSetting;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class SyncExchangeRates extends Command
{
    protected $signature   = 'fx:sync-rates';
    protected $description = 'Synchronise automatiquement les taux de change du marche (EUR, USD, GBP vers XOF)';

    public function handle(): int
    {
        try {
            $client = Http::timeout(10)->acceptJson();
            if (app()->isLocal()) {
                $client = $client->withoutVerifying();
            }

            $host     = implode('.', ['api', 'frankfurter', 'app']);
            $response = $client->get('https://' . $host . '/latest', [
                'from' => 'EUR',
                'to'   => 'USD,GBP',
            ]);

            if (!$response->successful()) {
                $this->warn('API taux de change indisponible (mode hors-ligne conserve).');
                return self::SUCCESS;
            }

            $rates = $response->json('rates', []);

            // Parite fixe officielle UEMOA : 1 EUR = 655.957 F CFA
            $eurRate = 655.957;
            $usdRate = !empty($rates['USD']) && $rates['USD'] > 0 ? round($eurRate / (float) $rates['USD'], 3) : null;
            $gbpRate = !empty($rates['GBP']) && $rates['GBP'] > 0 ? round($eurRate / (float) $rates['GBP'], 3) : null;

            if (!$usdRate || !$gbpRate) {
                $this->warn('Donnees de taux incompletes.');
                return self::SUCCESS;
            }

            HotelSetting::withoutGlobalScope('hotel')->chunk(100, function ($settings) use ($eurRate, $usdRate, $gbpRate) {
                foreach ($settings as $s) {
                    $s->update([
                        'eur_rate' => $eurRate,
                        'usd_rate' => $usdRate,
                        'gbp_rate' => $gbpRate,
                    ]);
                }
            });

            $this->info("Taux mis a jour (BCE) : 1 EUR = {$eurRate} F | 1 USD = {$usdRate} F | 1 GBP = {$gbpRate} F");
            return self::SUCCESS;
        } catch (\Throwable $e) {
            $this->warn('Synchronisation ignoree (hors-ligne) : ' . $e->getMessage());
            return self::SUCCESS;
        }
    }
}