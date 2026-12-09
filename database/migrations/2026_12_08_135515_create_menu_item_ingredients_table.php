<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menu_item_ingredients', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('menu_item_id')->index();
            $table->unsignedBigInteger('stock_item_id')->index();
            $table->decimal('quantity_required', 10, 3); // Ex: 0.250 kg, 1.000 unité, 0.330 L
            $table->timestamps();

            $table->unique(['menu_item_id', 'stock_item_id'], 'unique_menu_stock_ingredient');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menu_item_ingredients');
    }
};
