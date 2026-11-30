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
        $table->decimal('catering_unit_price', 10, 2)->default(0)->after('room_rental_fee');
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
