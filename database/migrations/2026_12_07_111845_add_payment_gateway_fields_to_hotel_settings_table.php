<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hotel_settings', function (Blueprint $table) {
            $table->boolean('payment_gateway_enabled')->default(false)->after('fne_point_of_sale');
            $table->string('payment_gateway_provider')->default('cinetpay')->after('payment_gateway_enabled');
            $table->string('payment_gateway_mode')->default('sandbox')->after('payment_gateway_provider');
            $table->string('payment_site_id')->nullable()->after('payment_gateway_mode');
            $table->text('payment_api_key')->nullable()->after('payment_site_id');
            $table->text('payment_secret_key')->nullable()->after('payment_api_key');
        });
    }

    public function down(): void
    {
        Schema::table('hotel_settings', function (Blueprint $table) {
            $table->dropColumn([
                'payment_gateway_enabled',
                'payment_gateway_provider',
                'payment_gateway_mode',
                'payment_site_id',
                'payment_api_key',
                'payment_secret_key',
            ]);
        });
    }
};
