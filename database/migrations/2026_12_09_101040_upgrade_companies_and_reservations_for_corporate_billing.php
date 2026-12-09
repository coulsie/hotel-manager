<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            if (!Schema::hasColumn('companies', 'contact_name')) {
                $table->string('contact_name')->nullable()->after('tax_id');
            }
            if (!Schema::hasColumn('companies', 'credit_limit')) {
                $table->decimal('credit_limit', 14, 2)->default(1500000.00)->after('negotiated_discount');
            }
            if (!Schema::hasColumn('companies', 'payment_terms_days')) {
                $table->integer('payment_terms_days')->default(30)->after('credit_limit');
            }
            if (!Schema::hasColumn('companies', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('payment_terms_days');
            }
        });

        Schema::table('reservations', function (Blueprint $table) {
            if (!Schema::hasColumn('reservations', 'company_id')) {
                $table->unsignedBigInteger('company_id')->nullable()->index()->after('room_id');
            }
            if (!Schema::hasColumn('reservations', 'corporate_settled_at')) {
                $table->timestamp('corporate_settled_at')->nullable()->after('status');
            }
            if (!Schema::hasColumn('reservations', 'corporate_billing_id')) {
                $table->unsignedBigInteger('corporate_billing_id')->nullable()->after('corporate_settled_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->dropColumn(['company_id', 'corporate_settled_at', 'corporate_billing_id']);
        });
        Schema::table('companies', function (Blueprint $table) {
            $table->dropColumn(['contact_name', 'credit_limit', 'payment_terms_days', 'is_active']);
        });
    }
};
