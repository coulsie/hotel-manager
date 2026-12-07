<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->index('created_at', 'idx_invoices_created_at');
            $table->index('fne_certified_at', 'idx_invoices_fne_certified_at');
            $table->index('fne_status', 'idx_invoices_fne_status');
            $table->index('client_ncc', 'idx_invoices_client_ncc');
        });

        Schema::table('billings', function (Blueprint $table) {
            $table->index('created_at', 'idx_billings_created_at');
            $table->index(['status', 'created_at'], 'idx_billings_status_created_at');
            $table->index('service_type', 'idx_billings_service_type');
        });
    }

    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->dropIndex('idx_invoices_created_at');
            $table->dropIndex('idx_invoices_fne_certified_at');
            $table->dropIndex('idx_invoices_fne_status');
            $table->dropIndex('idx_invoices_client_ncc');
        });

        Schema::table('billings', function (Blueprint $table) {
            $table->dropIndex('idx_billings_created_at');
            $table->dropIndex('idx_billings_status_created_at');
            $table->dropIndex('idx_billings_service_type');
        });
    }
};
