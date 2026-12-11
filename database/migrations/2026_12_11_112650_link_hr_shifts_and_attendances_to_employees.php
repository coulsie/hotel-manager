<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['staff_shifts', 'staff_attendances'] as $tableName) {
            if (Schema::hasTable($tableName)) {
                Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                    if (!Schema::hasColumn($tableName, 'employee_id')) {
                        $table->unsignedBigInteger('employee_id')->nullable()->index()->after('id');
                    }
                    if (Schema::hasColumn($tableName, 'user_id')) {
                        $table->unsignedBigInteger('user_id')->nullable()->change();
                    }
                });
            }
        }
    }

    public function down(): void
    {
        foreach (['staff_shifts', 'staff_attendances'] as $tableName) {
            if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, 'employee_id')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->dropColumn('employee_id');
                });
            }
        }
    }
};
