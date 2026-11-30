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
    Schema::table('event_inquiries', function (Blueprint $table) {
        // 1. Pause-café (Nombre × Prix unitaire = Montant)
        $table->integer('coffee_count')->default(0)->after('room_rental_fee');
        $table->decimal('coffee_unit_price', 10, 2)->default(0)->after('coffee_count');
        $table->decimal('coffee_total', 12, 2)->default(0)->after('coffee_unit_price');

        // 2. Restaurant / Déjeuner (Nombre × Prix unitaire = Montant)
        $table->integer('restaurant_count')->default(0)->after('coffee_total');
        $table->decimal('restaurant_unit_price', 10, 2)->default(0)->after('restaurant_count');
        $table->decimal('restaurant_total', 12, 2)->default(0)->after('restaurant_unit_price');

        // 3. Forfait Coworking / Séminaire par personne (Nombre × Prix unitaire = Montant)
        $table->integer('package_count')->default(0)->after('restaurant_total');
        $table->decimal('package_unit_price', 10, 2)->default(0)->after('package_count');
        $table->decimal('package_total', 12, 2)->default(0)->after('package_unit_price');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('event_inquiries', function (Blueprint $table) {
            //
        });
    }
};
