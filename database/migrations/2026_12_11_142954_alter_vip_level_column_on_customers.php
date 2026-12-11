<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE `customers` MODIFY `vip_level` VARCHAR(30) NOT NULL DEFAULT 'standard'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE `customers` MODIFY `vip_level` ENUM('standard', 'regular', 'vip') NOT NULL DEFAULT 'standard'");
    }
};
