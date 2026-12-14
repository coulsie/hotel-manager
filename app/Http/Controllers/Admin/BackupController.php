<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class BackupController extends Controller
{
    /**
     * Générer et télécharger une sauvegarde SQL (complète pour le Super-Admin, isolée par hôtel pour un client Cloud)
     */
    public function downloadSql()
    {
        $hotelId = Auth::user()?->hotel_id;
        $dbName  = config('database.connections.mysql.database');
        $tables  = DB::select('SHOW TABLES');
        $keyName = 'Tables_in_' . $dbName;

        // Tables globales système à ne pas exposer dans un export par hôtel
        $systemTables = ['hotels', 'migrations', 'failed_jobs', 'jobs', 'sessions', 'cache', 'cache_locks', 'password_reset_tokens'];

        $sqlDump  = "-- ========================================================\n";
        $sqlDump .= "-- SAUVEGARDE HOTEL MANAGER : {$dbName}" . ($hotelId ? " (Hôtel ID #{$hotelId})" : " (COMPLET)") . "\n";
        $sqlDump .= "-- Date : " . now()->format('d/m/Y H:i:s') . "\n";
        $sqlDump .= "-- ========================================================\n\n";
        $sqlDump .= "SET FOREIGN_KEY_CHECKS=0;\n\n";

        foreach ($tables as $tableObj) {
            $table = $tableObj->$keyName;

            if ($hotelId && in_array($table, $systemTables, true)) {
                continue;
            }

            // En mode Super-Admin, inclure la structure complète ; en mode Hôtel, exporter uniquement ses données
            if (is_null($hotelId)) {
                $createStmt = DB::select("SHOW CREATE TABLE `{$table}`");
                $createSql  = $createStmt[0]->{'Create Table'};

                $sqlDump .= "-- Structure de la table `{$table}`\n";
                $sqlDump .= "DROP TABLE IF EXISTS `{$table}`;\n";
                $sqlDump .= $createSql . ";\n\n";
            }

            $query = DB::table($table);
            if ($hotelId && Schema::hasColumn($table, 'hotel_id')) {
                $query->where('hotel_id', $hotelId);
            } elseif ($hotelId && !in_array($table, ['roles', 'permissions', 'role_has_permissions', 'model_has_roles', 'model_has_permissions'], true)) {
                continue;
            }

            $rows = $query->get();
            if ($rows->count() > 0) {
                $sqlDump .= "-- Données de la table `{$table}`\n";
                foreach ($rows as $row) {
                    $rowArray = (array) $row;
                    $columns  = array_map(fn ($col) => "`{$col}`", array_keys($rowArray));
                    $values   = array_map(function ($val) {
                        if ($val === null) {
                            return 'NULL';
                        }
                        return "'" . addslashes((string) $val) . "'";
                    }, array_values($rowArray));

                    $sqlDump .= "INSERT INTO `{$table}` (" . implode(', ', $columns) . ") VALUES (" . implode(', ', $values) . ");\n";
                }
                $sqlDump .= "\n";
            }
        }

        $sqlDump .= "SET FOREIGN_KEY_CHECKS=1;\n";

        $prefix   = $hotelId ? "backup_hotel_{$hotelId}_" : 'backup_hotel_manager_';
        $fileName = $prefix . now()->format('Y-m-d_His') . '.sql';

        return response($sqlDump, 200, [
            'Content-Type'        => 'application/sql',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
        ]);
    }
}
