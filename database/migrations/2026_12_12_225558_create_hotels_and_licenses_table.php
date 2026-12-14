<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hotels', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('city')->default('Abidjan');
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->enum('deployment_mode', ['cloud', 'local'])->default('cloud');
            $table->enum('plan_type', ['monthly', 'annual', 'lifetime'])->default('monthly');
            $table->unsignedInteger('monthly_fee')->default(50000);
            $table->unsignedInteger('max_rooms')->default(30);
            $table->enum('status', ['active', 'suspended', 'expired'])->default('active');
            $table->date('expires_at')->nullable();
            $table->string('machine_fingerprint')->nullable();
            $table->text('license_key')->nullable();
            $table->timestamps();
        });

        // Rattacher les utilisateurs à un hôtel (null = Super-Admin propriétaire de la plateforme)
        if (Schema::hasTable('users') && !Schema::hasColumn('users', 'hotel_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->unsignedBigInteger('hotel_id')->nullable()->after('id');
            });
        }

        // Créer l'hôtel pilote par défaut (ID = 1) et lui rattacher les utilisateurs existants
        $defaultHotelId = DB::table('hotels')->insertGetId([
            'name'            => 'Grand Hôtel Lagune Abidjan',
            'city'            => 'Abidjan',
            'deployment_mode' => 'local',
            'plan_type'       => 'lifetime',
            'monthly_fee'     => 0,
            'max_rooms'       => 50,
            'status'          => 'active',
            'expires_at'      => null,
            'created_at'      => now(),
            'updated_at'      => now(),
        ]);

        if (Schema::hasTable('users')) {
            DB::table('users')->whereNull('hotel_id')->update(['hotel_id' => $defaultHotelId]);
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('users') && Schema::hasColumn('users', 'hotel_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('hotel_id');
            });
        }
        Schema::dropIfExists('hotels');
    }
};
