<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('event_inquiries') && !Schema::hasColumn('event_inquiries', 'hotel_id')) {
            Schema::table('event_inquiries', function (Blueprint $table) {
                $table->unsignedBigInteger('hotel_id')->default(1)->after('id')->index();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('event_inquiries') && Schema::hasColumn('event_inquiries', 'hotel_id')) {
            Schema::table('event_inquiries', function (Blueprint $table) {
                $table->dropColumn('hotel_id');
            });
        }
    }
};
