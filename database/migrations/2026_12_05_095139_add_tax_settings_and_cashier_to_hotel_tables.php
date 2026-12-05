<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hotel_settings', function (Blueprint $table) {
            if (!Schema::hasColumn('hotel_settings', 'vat_rate')) {
                $table->decimal('vat_rate', 5, 2)->default(18.00)->after('rccm');
            }
            if (!Schema::hasColumn('hotel_settings', 'tourist_tax_per_night')) {
                $table->decimal('tourist_tax_per_night', 10, 2)->default(0)->after('vat_rate');
            }
        });

        Schema::table('invoices', function (Blueprint $table) {
            if (!Schema::hasColumn('invoices', 'user_id')) {
                $table->unsignedBigInteger('user_id')->nullable()->index()->after('reservation_id');
            }
            if (!Schema::hasColumn('invoices', 'cashier_name')) {
                $table->string('cashier_name')->nullable()->after('user_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('hotel_settings', function (Blueprint $table) {
            $table->dropColumn(['vat_rate', 'tourist_tax_per_night']);
        });

        Schema::table('invoices', function (Blueprint $table) {
            $table->dropColumn(['user_id', 'cashier_name']);
        });
    }
};

