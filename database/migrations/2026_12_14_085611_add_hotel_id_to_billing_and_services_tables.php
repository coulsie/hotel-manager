<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $tables = [
            'orders',
            'extra_services',
            'space_bookings',
            'conference_spaces',
            'activity_bookings',
            'restaurant_tables',
            'menus',
        ];

        foreach ($tables as $t) {
            if (Schema::hasTable($t) && !Schema::hasColumn($t, 'hotel_id')) {
                Schema::table($t, function (Blueprint $table) {
                    $table->unsignedBigInteger('hotel_id')->default(1)->after('id')->index();
                });
            }
        }
    }

    public function down(): void
    {
        $tables = [
            'orders',
            'extra_services',
            'space_bookings',
            'conference_spaces',
            'activity_bookings',
            'restaurant_tables',
            'menus',
        ];

        foreach ($tables as $t) {
            if (Schema::hasTable($t) && Schema::hasColumn($t, 'hotel_id')) {
                Schema::table($t, function (Blueprint $table) {
                    $table->dropColumn('hotel_id');
                });
            }
        }
    }
};
