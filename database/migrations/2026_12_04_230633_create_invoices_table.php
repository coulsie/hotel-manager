<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();

            // Référence interne et lien réservation/client
            $table->string('invoice_number')->unique();      // Ex: FAC-2026-0001
            $table->unsignedBigInteger('reservation_id')->nullable()->index();
            $table->string('client_name');
            $table->string('client_ncc')->nullable();        // Obligatoire si client entreprise (B2B)
            $table->string('client_phone')->nullable();
            $table->string('client_email')->nullable();
            $table->enum('invoice_type', ['B2C', 'B2B', 'B2G', 'B2F'])->default('B2C');

            // Montants financiers (FCFA)
            $table->decimal('subtotal_ht', 12, 2);
            $table->decimal('tax_amount', 12, 2)->default(0);     // TVA (18%)
            $table->decimal('tourist_tax', 12, 2)->default(0);    // Taxe touristique / séjour si applicable
            $table->decimal('total_ttc', 12, 2);
            $table->string('payment_method')->default('cash');    // cash, card, mobile_money, transfer

            // Données de certification FNE (DGI)
            $table->enum('fne_status', ['pending', 'certified', 'failed', 'skipped'])
                ->default('pending')
                ->index();
            $table->string('fne_reference')->nullable()->unique(); // Numéro officiel attribué par la DGI
            $table->string('fne_token')->nullable();               // Identifiant unique / Sceau fiscal
            $table->text('fne_qr_data')->nullable();               // URL ou chaîne brute du QR Code DGI
            $table->string('fne_qr_image_path')->nullable();       // Chemin image QR Code si généré localement
            $table->string('fne_point_of_sale')->nullable();       // Caisse ayant certifié la facture
            $table->timestamp('fne_certified_at')->nullable();
            $table->json('fne_raw_response')->nullable();          // Journal complet de la réponse API (audit DGI)
            $table->text('fne_error_message')->nullable();         // Raison de l'échec en cas de rejet

            // Gestion des avoirs (Annulation / Rectification DGI)
            $table->foreignId('parent_invoice_id')->nullable()->constrained('invoices')->nullOnDelete();
            $table->boolean('is_credit_note')->default(false);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
