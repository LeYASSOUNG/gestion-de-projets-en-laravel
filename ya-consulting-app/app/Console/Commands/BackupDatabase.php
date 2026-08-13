<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

/**
 * Commande Artisan de sauvegarde locale de la base SQLite.
 *
 * Exécute une copie horodatée du fichier database.sqlite dans le dossier storage/app/backups.
 */
class BackupDatabase extends Command
{
    /** Signature de la commande CLI */
    protected $signature = 'db:backup';

    /** Description de la commande */
    protected $description = 'Sauvegarde de la base de données SQLite du projet';

    /**
     * Traite l'exécution de la sauvegarde.
     *
     * @return int Code de sortie de la commande (0 pour succès)
     */
    public function handle()
    {
        $dbPath = database_path('database.sqlite');

        if (!File::exists($dbPath)) {
            $this->error('Base de données SQLite introuvable.');
            return self::FAILURE;
        }

        $backupDir = storage_path('app/backups');

        if (!File::exists($backupDir)) {
            File::makeDirectory($backupDir, 0755, true);
        }

        $backupFile = $backupDir . '/backup_' . date('Y-m-d_H-i-s') . '.sqlite';

        if (File::copy($dbPath, $backupFile)) {
            $this->info("Sauvegarde réussie : {$backupFile}");
            
            activity()->log("Sauvegarde de la base de données effectuée");
            
            return self::SUCCESS;
        }

        $this->error('Échec de la sauvegarde.');
        return self::FAILURE;
    }
}

