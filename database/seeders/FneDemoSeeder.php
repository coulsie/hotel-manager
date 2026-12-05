<?php

namespace Database\Seeders;

use App\Models\HotelSetting;
use App\Models\Invoice;
use App\Services\FneService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;

class FneDemoSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Pré-remplir les paramètres de l'hôtel et activer le mode simulation (Mock)
        $setting = HotelSetting::firstOrCreate([]);
        $setting->update([
            'hotel_name'        => 'Grand Hôtel Lagune Abidjan',
            'address'           => 'Boulevard de Marseille, Zone 4, Abidjan, Côte d\'Ivoire',
            'phones'            => ['+225 27 21 00 00 00', '+225 07 00 00 00 01'],
            'email'             => 'reception@grandhotellagune.ci',
            'website'           => 'https://grandhotellagune.ci',
            'ncc'               => '1845920 K',
            'rccm'              => 'CI-ABJ-2023-B-45890',
            'bank_accounts'     => [
                ['bank' => 'NSIA Banque CI', 'iban' => 'CI93 CI04 2012 3400 5678 9012 34'],
                ['bank' => 'SGBCI', 'iban' => 'CI93 CI00 8011 1100 2233 4455 66'],
            ],
            'fne_enabled'       => true,
            'fne_mode'          => 'mock',
            'fne_point_of_sale' => 'CAISSE-01',
        ]);

        Cache::forget('hotel_settings');

        // 2. Créer une facture de démonstration (Client Entreprise B2B)
        $invoice = Invoice::create([
            'invoice_number' => 'FAC-DEMO-' . now()->format('Ymd-His'),
            'client_name'    => 'SOCIÉTÉ IVOIRIENNE DE DISTRIBUTION (SID)',
            'client_ncc'     => '0912345 M',
            'client_phone'   => '+225 05 00 00 00 02',
            'client_email'   => 'comptabilite@sid.ci',
            'invoice_type'   => 'B2B',
            'subtotal_ht'    => 150000,
            'tax_amount'     => 27000,
            'tourist_tax'    => 3000,
            'total_ttc'      => 180000,
            'payment_method' => 'card',
            'fne_status'     => 'pending',
        ]);

        // 3. Ajouter les lignes de prestations
        $invoice->items()->createMany([
            [
                'code'          => 'CH-EXEC',
                'description'   => 'Séjour Chambre Exécutive (2 nuits x 65 000 FCFA)',
                'quantity'      => 2,
                'unit_price_ht' => 65000,
                'discount'      => 0,
                'tax_codes'     => ['TVA'],
                'total_ht'      => 130000,
            ],
            [
                'code'          => 'PDJ-BUFFET',
                'description'   => 'Petit-déjeuner Buffet Continental (2 jours)',
                'quantity'      => 2,
                'unit_price_ht' => 10000,
                'discount'      => 0,
                'tax_codes'     => ['TVA'],
                'total_ht'      => 20000,
            ],
        ]);

        // 4. Lancer la certification FNE immédiate
        $certifiedInvoice = app(FneService::class)->certifyInvoice($invoice);

        $this->command->info("Paramètres de l'hôtel configurés avec succès.");
        $this->command->info("Facture de test créée (ID : {$certifiedInvoice->id})");
        $this->command->info("Référence FNE générée : {$certifiedInvoice->fne_reference}");
    }
}
