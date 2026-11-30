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
        $table->decimal('room_rental_fee', 12, 2)->default(0)->after('details');
        $table->decimal('catering_fee', 12, 2)->default(0)->after('room_rental_fee');
        $table->decimal('equipment_fee', 12, 2)->default(0)->after('catering_fee');
        $table->decimal('quoted_total', 12, 2)->default(0)->after('equipment_fee');
        $table->text('admin_notes')->nullable()->after('quoted_total');
        $table->timestamp('quoted_at')->nullable()->after('admin_notes');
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
