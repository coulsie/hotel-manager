<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
       public function up(): void
    {
        Schema::create('hotel_payments', function (Blueprint $table) {
            $table->engine = 'Aria';
            $table->id();
            $table->unsignedBigInteger('hotel_id')->index();
            $table->string('receipt_number', 50)->unique();
            $table->unsignedInteger('months_count')->default(1);
            $table->unsignedBigInteger('amount');
            $table->string('payment_method', 50)->default('wave');
            $table->string('reference', 100)->nullable();
            $table->date('period_start');
            $table->date('period_end');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }


    public function down(): void
    {
        Schema::dropIfExists('hotel_payments');
    }
};
