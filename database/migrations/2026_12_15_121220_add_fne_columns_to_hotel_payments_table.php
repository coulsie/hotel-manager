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
       Schema::table('hotel_payments', function (Blueprint $table) {
        $table->string('fne_reference', 100)->nullable()->after('notes');
        $table->text('fne_token')->nullable()->after('fne_reference');
        $table->string('fne_status', 30)->nullable()->after('fne_token'); // certified, pending, error
    });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('hotel_payments', function (Blueprint $table) {
            //
        });
    }
};
