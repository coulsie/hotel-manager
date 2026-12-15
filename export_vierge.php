<?php
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

$dbName  = config('database.connections.mysql.database');
$tables  = DB::select('SHOW TABLES');
$keyName = 'Tables_in_' . $dbName;
$keep    = ['migrations', 'roles', 'permissions', 'role_has_permissions'];

$sql  = "-- MODELE VIERGE HOTEL MANAGER\n";
$sql .= "SET FOREIGN_KEY_CHECKS=0;\n\n";

foreach ($tables as $tObj) {
    $table  = $tObj->$keyName;
    $create = DB::select("SHOW CREATE TABLE `{$table}`");
    $sql   .= "DROP TABLE IF EXISTS `{$table}`;\n" . $create[0]->{'Create Table'} . ";\n\n";

    if (in_array($table, $keep, true)) {
        foreach (DB::table($table)->get() as $row) {
            $arr  = (array) $row;
            $cols = array_map(fn($c) => "`{$c}`", array_keys($arr));
            $vals = array_map(fn($v) => $v === null ? 'NULL' : "'" . addslashes((string) $v) . "'", array_values($arr));
            $sql .= "INSERT INTO `{$table}` (" . implode(', ', $cols) . ") VALUES (" . implode(', ', $vals) . ");\n";
        }
        $sql .= "\n";
    }
}

$sql .= "INSERT INTO `hotels` (`id`, `name`, `city`, `deployment_mode`, `plan_type`, `monthly_fee`, `max_rooms`, `status`, `created_at`, `updated_at`) VALUES (1, 'Mon Etablissement Hotelier', 'Abidjan', 'local', 'lifetime', 0, 100, 'active', NOW(), NOW());\n";
$sql .= "INSERT INTO `hotel_settings` (`id`, `hotel_id`, `hotel_name`, `address`, `phones`, `bank_accounts`, `vat_rate`, `tourist_tax_per_night`, `ticket_retention_days`, `fne_enabled`, `fne_mode`, `fne_api_url`, `fne_point_of_sale`, `payment_gateway_enabled`, `payment_gateway_provider`, `payment_gateway_mode`, `created_at`, `updated_at`) VALUES (1, 1, 'Mon Etablissement Hotelier', 'Abidjan, Cote d''Ivoire', '[\"\",\"\",\"\"]', '[{\"bank\":\"\",\"iban\":\"\"}]', 18.00, 0, 2, 0, 'mock', 'http://54.247.95.218', 'CAISSE-01', 0, 'cinetpay', 'sandbox', NOW(), NOW());\n";

$pwdHash = addslashes(Hash::make('ADM001'));
$sql .= "INSERT INTO `users` (`id`, `hotel_id`, `matricule`, `name`, `email`, `password`, `must_change_password`, `created_at`, `updated_at`) VALUES (1, 1, 'ADM001', 'Administrateur Hotel', 'admin@hotel.ci', '{$pwdHash}', 1, NOW(), NOW());\n";

$roleId = DB::table('roles')->where('name', 'admin')->value('id') ?? 1;
$sql .= "INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES ({$roleId}, 'App\\\\Models\\\\User', 1);\n\n";
$sql .= "SET FOREIGN_KEY_CHECKS=1;\n";

file_put_contents(__DIR__ . '/modele_vierge_hotel_manager.sql', $sql);
echo "[OK] modele_vierge_hotel_manager.sql genere (" . round(filesize(__DIR__ . '/modele_vierge_hotel_manager.sql') / 1024, 1) . " Ko)." . PHP_EOL;
