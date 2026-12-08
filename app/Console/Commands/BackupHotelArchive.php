<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use ZipArchive;

class BackupHotelArchive extends Command
{
    protected $signature = 'hotel:backup {--keep=30 : Nombre de jours de conservation des archives locales}';
    protected $description = 'Sauvegarde complète (Base de données SQL + Logos/Documents) dans une archive ZIP horodatée';

    public function handle(): int
    {
        $this->info('Démarrage de la sauvegarde archivage Hotel Manager...');

        $backupDir = storage_path('app/backups');
        File::ensureDirectoryExists($backupDir);

        $timestamp = now()->format('Y-m-d_His');
        $sqlFile   = "{$backupDir}/db_{$timestamp}.sql";
        $zipFile   = "{$backupDir}/archive_hotel_{$timestamp}.zip";

        // 1. Export SQL via mysqldump
        $dbConfig = config('database.connections.' . config('database.default'));
        $host     = $dbConfig['host'] ?? '127.0.0.1';
        $port     = $dbConfig['port'] ?? '3306';
        $database = $dbConfig['database'];
        $username = $dbConfig['username'];
        $password = $dbConfig['password'] ?? '';

        // Détection automatique de mysqldump sous WAMP64 Windows ou PATH système
        $mysqldumpBin = $this->findMysqldumpBinary();

        $passArg = $password !== '' ? '--password=' . escapeshellarg($password) : '';
        $command = sprintf(
            '%s --host=%s --port=%s --user=%s %s --single-transaction --routines --triggers %s > %s 2>&1',
            escapeshellarg($mysqldumpBin),
            escapeshellarg((string) $host),
            escapeshellarg((string) $port),
            escapeshellarg((string) $username),
            $passArg,
            escapeshellarg((string) $database),
            escapeshellarg($sqlFile)
        );

        exec($command, $output, $returnCode);

        if ($returnCode !== 0 || !file_exists($sqlFile) || filesize($sqlFile) === 0) {
            $this->error("Échec de l'export SQL (code {$returnCode}). Détail : " . implode("\n", $output));
            return self::FAILURE;
        }
        // Ajout automatique de SET FOREIGN_KEY_CHECKS = 0/1 pour faciliter les imports phpMyAdmin / GitHub
        $rawSql = File::get($sqlFile);
        $wrappedSql = "-- Export Hotel Manager\nSET FOREIGN_KEY_CHECKS = 0;\n\n"
            . $rawSql
            . "\n\nSET FOREIGN_KEY_CHECKS = 1;\n";
        File::put($sqlFile, $wrappedSql);


        // 2. Création de l'archive ZIP (SQL + fichiers publics)
        $zip = new ZipArchive();
        if ($zip->open($zipFile, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            $this->error("Impossible de créer le fichier ZIP : {$zipFile}");
            return self::FAILURE;
        }

        $zip->addFile($sqlFile, "database_{$timestamp}.sql");

        $publicStorage = storage_path('app/public');
        if (File::exists($publicStorage)) {
            $files = new RecursiveIteratorIterator(
                new RecursiveDirectoryIterator($publicStorage, RecursiveDirectoryIterator::SKIP_DOTS),
                RecursiveIteratorIterator::LEAVES_ONLY
            );

            foreach ($files as $file) {
                if (!$file->isDir()) {
                    $filePath     = $file->getRealPath();
                    $relativePath = 'storage_public/' . substr($filePath, strlen($publicStorage) + 1);
                    $zip->addFile($filePath, $relativePath);
                }
            }
        }

        $zip->close();

        // Suppression du fichier .sql brut une fois compressé dans le ZIP
        File::delete($sqlFile);

        // 3. Nettoyage automatique des archives locales plus anciennes que --keep jours
        $keepDays = (int) $this->option('keep');
        $cutoff   = now()->subDays($keepDays)->timestamp;

        foreach (File::files($backupDir) as $existingFile) {
            if ($existingFile->getExtension() === 'zip' && $existingFile->getMTime() < $cutoff) {
                File::delete($existingFile->getRealPath());
            }
        }

        $sizeMb = round(filesize($zipFile) / 1048576, 2);
        $this->info("Sauvegarde terminée avec succès : {$zipFile} ({$sizeMb} Mo)");

        return self::SUCCESS;
    }

    protected function findMysqldumpBinary(): string
    {
        // Recherche dans les dossiers MariaDB / MySQL de WAMP64 sous Windows
        $wampPatterns = [
            'C:\\wamp64\\bin\\mariadb\\mariadb*\\bin\\mysqldump.exe',
            'C:\\wamp64\\bin\\mysql\\mysql*\\bin\\mysqldump.exe',
        ];

        foreach ($wampPatterns as $pattern) {
            $matches = glob($pattern);
            if (!empty($matches)) {
                rsort($matches); // Prend la version la plus récente
                return $matches[0];
            }
        }

        return 'mysqldump';
    }
}
