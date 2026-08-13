<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * Seeder Principal (DatabaseSeeder).
 *
 * Orchestre l'exécution séquentielle de tous les seeders de l'application :
 * 1. Initialisation des rôles, permissions et du compte administrateur principal.
 * 2. Création du référentiel des catégories de dépenses par défaut.
 */
class DatabaseSeeder extends Seeder
{
    /**
     * Exécute les seeders applicatifs.
     */
    public function run(): void
    {
        $this->call([
            RolesAndPermissionsSeeder::class,
            ExpenseCategorySeeder::class,
        ]);
    }
}

