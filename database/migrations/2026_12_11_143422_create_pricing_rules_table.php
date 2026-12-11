<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pricing_rules', function (Blueprint $table) {
            $table->engine = 'MyISAM';
            $table->id();
            $table->string('name'); // Ex: Tarif Week-end, Haute Saison Décembre, Sommet / CAN Abidjan
            $table->string('rule_type', 30)->default('season'); // weekend, season, event, occupancy
            $table->string('room_type')->nullable(); // null = toutes les catégories, ou Standard, Luxe, Suite VIP...
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->string('days_of_week', 50)->nullable(); // Ex: "5,6" pour Vendredi & Samedi
            $table->string('adjustment_type', 20)->default('percent'); // percent (+15% / -10%) ou fixed (+10000 F)
            $table->decimal('adjustment_value', 10, 2)->default(0); // Ex: 15.00 (+15%) ou -10.00 (-10%)
            $table->integer('priority')->default(10);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pricing_rules');
    }
};
