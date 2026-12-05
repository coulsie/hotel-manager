<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoice_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invoice_id')->constrained()->cascadeOnDelete();

            $table->string('code')->nullable();               // Ex: CH-101, PDJ, RESTAU
            $table->string('description');                    // Ex: Nuitée Chambre Standard (2 nuits)
            $table->decimal('quantity', 8, 2)->default(1);
            $table->decimal('unit_price_ht', 12, 2);
            $table->decimal('discount', 12, 2)->default(0);
            $table->json('tax_codes')->nullable();            // Ex: ["TVA"] (18%) ou ["EXO"] (exonéré)
            $table->decimal('total_ht', 12, 2);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoice_items');
    }
};
