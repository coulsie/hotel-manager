<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('hotel_settings', function (Blueprint $table) {
            $table->id();

            // Identité et coordonnées générales
            $table->string('hotel_name')->default('Hotel Manager Resort');
            $table->text('address')->nullable();
            $table->json('phones')->nullable();               // Liste flexible (3 numéros ou plus)
            $table->string('email')->nullable();
            $table->string('website')->nullable();
            $table->string('logo')->nullable();               // Chemin dans storage/app/public/logos/

            // Identifiants fiscaux et bancaires (Côte d'Ivoire)
            $table->string('ncc')->nullable();                // Numéro de Compte Contribuable
            $table->string('rccm')->nullable();               // Registre du Commerce
            $table->json('bank_accounts')->nullable();        // Liste des banques et RIB/IBAN

            // Paramètres API FNE (DGI Côte d'Ivoire)
            $table->boolean('fne_enabled')->default(false);
            $table->enum('fne_mode', ['mock', 'sandbox', 'production'])->default('mock');
            $table->string('fne_api_url')->nullable();
            $table->text('fne_api_key')->nullable();
            $table->string('fne_point_of_sale')->default('CAISSE-01');

            $table->timestamps();
        });
   }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hotel_settings');
    }
};
