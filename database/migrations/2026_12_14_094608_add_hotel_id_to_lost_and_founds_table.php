<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('lost_and_founds') && !Schema::hasColumn('lost_and_founds', 'hotel_id')) {
            Schema::table('lost_and_founds', function (Blueprint $table) {
                $table->unsignedBigInteger('hotel_id')->default(1)->after('id')->index();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('lost_and_founds') && Schema::hasColumn('lost_and_founds', 'hotel_id')) {
            Schema::table('lost_and_founds', function (Blueprint $table) {
                $table->dropColumn('hotel_id');
            });
        }
    }
};
