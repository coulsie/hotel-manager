<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rooms', function (Blueprint $table) {
            if (!Schema::hasColumn('rooms', 'ac_power_state')) {
                $table->string('ac_power_state', 20)->default('eco')->after('status'); // on, eco, off
            }
            if (!Schema::hasColumn('rooms', 'target_temperature')) {
                $table->unsignedTinyInteger('target_temperature')->default(24)->after('ac_power_state');
            }
            if (!Schema::hasColumn('rooms', 'iot_device_ip')) {
                $table->string('iot_device_ip', 100)->nullable()->after('target_temperature');
            }
        });
    }

    public function down(): void
    {
        Schema::table('rooms', function (Blueprint $table) {
            $table->dropColumn(['ac_power_state', 'target_temperature', 'iot_device_ip']);
        });
    }
};
