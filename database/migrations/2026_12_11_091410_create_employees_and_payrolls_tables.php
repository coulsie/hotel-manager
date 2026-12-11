<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('employees')) {
            Schema::create('employees', function (Blueprint $table) {
                $table->engine = 'MyISAM';
                $table->id();
                $table->string('matricule', 50)->unique();
                $table->string('full_name');
                $table->string('position')->default('Agent Polyvalent');
                $table->string('department')->default('Hébergement');
                $table->string('phone', 50)->nullable();
                $table->string('cnps_number', 50)->nullable();
                $table->decimal('base_salary', 12, 2)->default(0);
                $table->date('hire_date')->nullable();
                $table->unsignedBigInteger('user_id')->nullable()->index();
                $table->unsignedBigInteger('housekeeper_id')->nullable()->index();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (Schema::hasTable('staff_advances')) {
            Schema::table('staff_advances', function (Blueprint $table) {
                if (!Schema::hasColumn('staff_advances', 'employee_id')) {
                    $table->unsignedBigInteger('employee_id')->nullable()->index()->after('user_id');
                }
                $table->unsignedBigInteger('user_id')->nullable()->change();
            });
        }

        if (!Schema::hasTable('payrolls')) {
            Schema::create('payrolls', function (Blueprint $table) {
                $table->engine = 'MyISAM';
                $table->id();
                $table->unsignedBigInteger('employee_id')->index();
                $table->string('period', 7)->index();
                $table->decimal('base_salary', 12, 2)->default(0);
                $table->decimal('bonuses', 12, 2)->default(0);
                $table->decimal('cnps_deduction', 12, 2)->default(0);
                $table->decimal('other_deductions', 12, 2)->default(0);
                $table->decimal('advances_deducted', 12, 2)->default(0);
                $table->decimal('net_salary', 12, 2)->default(0);
                $table->string('status', 20)->default('paid');
                $table->string('payment_method', 50)->nullable();
                $table->string('expense_voucher', 60)->nullable();
                $table->timestamp('paid_at')->nullable();
                $table->unsignedBigInteger('paid_by')->nullable();
                $table->timestamps();

                $table->unique(['employee_id', 'period']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('payrolls');
        if (Schema::hasTable('staff_advances') && Schema::hasColumn('staff_advances', 'employee_id')) {
            Schema::table('staff_advances', function (Blueprint $table) {
                $table->dropColumn('employee_id');
            });
        }
        Schema::dropIfExists('employees');
    }
};
