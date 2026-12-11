<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Paramètres fiscaux & sociaux configurables dans `hotel_settings`
        Schema::table('hotel_settings', function (Blueprint $table) {
            if (!Schema::hasColumn('hotel_settings', 'cnps_employee_rate')) {
                $table->decimal('cnps_employee_rate', 5, 2)->default(6.30); // CNPS salarié (%)
            }
            if (!Schema::hasColumn('hotel_settings', 'cnps_ceiling')) {
                $table->decimal('cnps_ceiling', 14, 2)->default(3375000.00); // Plafond CNPS retraite (FCFA)
            }
            if (!Schema::hasColumn('hotel_settings', 'cnps_employer_retirement_rate')) {
                $table->decimal('cnps_employer_retirement_rate', 5, 2)->default(7.70); // CNPS patronale retraite (%)
            }
            if (!Schema::hasColumn('hotel_settings', 'cnps_employer_pf_at_rate')) {
                $table->decimal('cnps_employer_pf_at_rate', 5, 2)->default(7.75); // PF (5.75%) + AT (2%) (%)
            }
            if (!Schema::hasColumn('hotel_settings', 'cnps_pf_at_ceiling')) {
                $table->decimal('cnps_pf_at_ceiling', 14, 2)->default(70000.00); // Plafond PF/AT (FCFA)
            }
            if (!Schema::hasColumn('hotel_settings', 'fdfp_rate')) {
                $table->decimal('fdfp_rate', 5, 2)->default(1.20); // FDFP (0.4% TA + 0.8% FPC)
            }
            if (!Schema::hasColumn('hotel_settings', 'its_ricf_per_part')) {
                $table->decimal('its_ricf_per_part', 12, 2)->default(11000.00); // Réduction d'impôt par part supplémentaire au-delà de 1
            }
            if (!Schema::hasColumn('hotel_settings', 'its_brackets')) {
                $table->json('its_brackets')->nullable(); // Barème progressif ITS DGI configurable
            }
        });

        // 2. Parts fiscales sur `employees`
        Schema::table('employees', function (Blueprint $table) {
            if (!Schema::hasColumn('employees', 'fiscal_parts')) {
                $table->decimal('fiscal_parts', 3, 1)->default(1.0)->after('cnps_number');
            }
        });

        // 3. Colonnes fiscales sur `payrolls`
        Schema::table('payrolls', function (Blueprint $table) {
            if (!Schema::hasColumn('payrolls', 'fiscal_parts')) {
                $table->decimal('fiscal_parts', 3, 1)->default(1.0)->after('period');
            }
            if (!Schema::hasColumn('payrolls', 'its_deduction')) {
                $table->decimal('its_deduction', 12, 2)->default(0)->after('cnps_deduction');
            }
            if (!Schema::hasColumn('payrolls', 'fdfp_employer')) {
                $table->decimal('fdfp_employer', 12, 2)->default(0)->after('advances_deducted');
            }
            if (!Schema::hasColumn('payrolls', 'cnps_employer')) {
                $table->decimal('cnps_employer', 12, 2)->default(0)->after('fdfp_employer');
            }
        });
    }

    public function down(): void
    {
        Schema::table('payrolls', function (Blueprint $table) {
            $table->dropColumn(['fiscal_parts', 'its_deduction', 'fdfp_employer', 'cnps_employer']);
        });
        Schema::table('employees', function (Blueprint $table) {
            $table->dropColumn('fiscal_parts');
        });
        Schema::table('hotel_settings', function (Blueprint $table) {
            $table->dropColumn([
                'cnps_employee_rate',
                'cnps_ceiling',
                'cnps_employer_retirement_rate',
                'cnps_employer_pf_at_rate',
                'cnps_pf_at_ceiling',
                'fdfp_rate',
                'its_ricf_per_part',
                'its_brackets',
            ]);
        });
    }
};
