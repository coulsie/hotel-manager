<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('rooms', function (Blueprint $table) {
            if (!Schema::hasColumn('rooms', 'hourly_rate')) {
                $table->decimal('hourly_rate', 10, 2)->default(5000)->after('price_per_night');
            }
            if (!Schema::hasColumn('rooms', 'allow_hourly')) {
                $table->boolean('allow_hourly')->default(true)->after('hourly_rate');
            }
        });

        Schema::table('magnetic_cards', function (Blueprint $table) {
            if (!Schema::hasColumn('magnetic_cards', 'stay_type')) {
                $table->string('stay_type', 20)->default('nightly')->after('room_id');
            }
            if (!Schema::hasColumn('magnetic_cards', 'duration_hours')) {
                $table->unsignedInteger('duration_hours')->nullable()->after('duration_days');
            }
        });

        // Initialiser un tarif horaire par défaut cohérent (ex. ~20% du tarif nuitée, minimum 5 000 F)
        DB::statement('UPDATE rooms SET hourly_rate = GREATEST(5000, ROUND(price_per_night * 0.20, -3)) WHERE hourly_rate = 5000');
    }

    public function down(): void
    {
        Schema::table('rooms', function (Blueprint $table) {
            $table->dropColumn(['hourly_rate', 'allow_hourly']);
        });

        Schema::table('magnetic_cards', function (Blueprint $table) {
            $table->dropColumn(['stay_type', 'duration_hours']);
        });
    }
};
