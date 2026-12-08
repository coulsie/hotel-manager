<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hotel_settings', function (Blueprint $table) {
            if (!Schema::hasColumn('hotel_settings', 'ticket_retention_days')) {
                $table->unsignedInteger('ticket_retention_days')->default(2)->after('tourist_tax_per_night');
            }
        });

        Schema::table('events', function (Blueprint $table) {
            if (!Schema::hasColumn('events', 'is_archived')) {
                $table->boolean('is_archived')->default(false)->index()->after('performance_date');
            }
        });
    }

    public function down(): void
    {
        Schema::table('hotel_settings', function (Blueprint $table) {
            $table->dropColumn('ticket_retention_days');
        });

        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn('is_archived');
        });
    }
};
