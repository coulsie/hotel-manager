<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('expenses', function (Blueprint $table) {
            if (!Schema::hasColumn('expenses', 'supplier_ncc')) {
                $table->string('supplier_ncc', 50)->nullable()->after('beneficiary');
            }
            if (!Schema::hasColumn('expenses', 'amount_ht')) {
                $table->decimal('amount_ht', 12, 2)->default(0)->after('amount');
            }
            if (!Schema::hasColumn('expenses', 'vat_rate')) {
                $table->decimal('vat_rate', 5, 2)->default(0)->after('amount_ht');
            }
            if (!Schema::hasColumn('expenses', 'vat_amount')) {
                $table->decimal('vat_amount', 12, 2)->default(0)->after('vat_rate');
            }
        });
    }

    public function down(): void
    {
        Schema::table('expenses', function (Blueprint $table) {
            $table->dropColumn(['supplier_ncc', 'amount_ht', 'vat_rate', 'vat_amount']);
        });
    }
};
