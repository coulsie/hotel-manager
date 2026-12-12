<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            if (!Schema::hasColumn('reservations', 'pre_checkin_token')) {
                $table->string('pre_checkin_token', 64)->nullable()->unique()->after('status');
            }
            if (!Schema::hasColumn('reservations', 'pre_checked_in_at')) {
                $table->timestamp('pre_checked_in_at')->nullable()->after('pre_checkin_token');
            }
            if (!Schema::hasColumn('reservations', 'estimated_arrival_time')) {
                $table->string('estimated_arrival_time', 10)->nullable()->after('pre_checked_in_at');
            }
        });

        Schema::table('customers', function (Blueprint $table) {
            if (!Schema::hasColumn('customers', 'id_front_path')) {
                $table->string('id_front_path')->nullable()->after('id_card_number');
            }
            if (!Schema::hasColumn('customers', 'id_back_path')) {
                $table->string('id_back_path')->nullable()->after('id_front_path');
            }
        });
    }

    public function down(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->dropColumn(['pre_checkin_token', 'pre_checked_in_at', 'estimated_arrival_time']);
        });
        Schema::table('customers', function (Blueprint $table) {
            $table->dropColumn(['id_front_path', 'id_back_path']);
        });
    }
};
