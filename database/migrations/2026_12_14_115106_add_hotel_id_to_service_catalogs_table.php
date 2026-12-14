<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('service_catalogs') && !Schema::hasColumn('service_catalogs', 'hotel_id')) {
            Schema::table('service_catalogs', function (Blueprint $table) {
                $table->unsignedBigInteger('hotel_id')->default(1)->after('id')->index();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('service_catalogs') && Schema::hasColumn('service_catalogs', 'hotel_id')) {
            Schema::table('service_catalogs', function (Blueprint $table) {
                $table->dropColumn('hotel_id');
            });
        }
    }
};
