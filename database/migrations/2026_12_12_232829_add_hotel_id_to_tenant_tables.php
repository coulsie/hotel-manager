<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private array $tables = [
        'hotel_settings',
        'rooms',
        'customers',
        'reservations',
        'billings',
        'expenses',
        'companies',
        'conferences',
        'shows',
        'events',
        'stocks',
        'lost_found_items',
    ];

    public function up(): void
    {
        foreach ($this->tables as $tableName) {
            if (Schema::hasTable($tableName) && !Schema::hasColumn($tableName, 'hotel_id')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->unsignedBigInteger('hotel_id')->default(1)->after('id')->index();
                });
                DB::table($tableName)->whereNull('hotel_id')->update(['hotel_id' => 1]);
            }
        }
    }

    public function down(): void
    {
        foreach ($this->tables as $tableName) {
            if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, 'hotel_id')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->dropColumn('hotel_id');
                });
            }
        }
    }
};
