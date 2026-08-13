<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

/**
 * Seeder d'Initialisation de la Sécurité (Rôles, Permissions & Compte Admin).
 *
 * Crée les permissions granulaires, configure la grille de rôles Spatie
 * ('admin', 'chef_projet', 'collaborateur') et génère le compte administrateur par défaut.
 */
class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Exécute le seeder des rôles et permissions.
     */
    public function run(): void
    {
        // Réinitialisation du cache Spatie Permission
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // ─── 1. Déclaration des Permissions ──────────────────────
        $permissions = [
            // Projets
            'view projects',   'create projects', 'edit projects',   'delete projects',
            // Dépenses
            'view expenses',   'create expenses', 'edit expenses',   'delete expenses',
            // Clients
            'view clients',    'create clients',  'edit clients',    'delete clients',
            // Rapports
            'generate reports', 'view reports',
            // Utilisateurs
            'manage users',
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm]);
        }

        // ─── 2. Attribution des Rôles ────────────────────────────

        // Administrateur — accès total à toutes les permissions
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $admin->syncPermissions(Permission::all());

        // Chef de projet — gestion de ses projets, dépenses, clients et rapports
        $chef = Role::firstOrCreate(['name' => 'chef_projet']);
        $chef->syncPermissions([
            'view projects', 'create projects', 'edit projects',
            'view expenses', 'create expenses', 'edit expenses', 'delete expenses',
            'view clients', 'create clients', 'edit clients', 'delete clients',
            'view reports', 'generate reports',
        ]);

        // Collaborateur — accès en lecture seule
        $collab = Role::firstOrCreate(['name' => 'collaborateur']);
        $collab->syncPermissions([
            'view projects',
            'view expenses',
            'view clients',
        ]);

        // ─── 3. Compte Administrateur Initial ─────────────────────
        $adminUser = User::updateOrCreate(
            ['email' => 'ya-consulting@ges-pro.com'],
            [
                'name'     => 'Administrateur YA',
                'password' => Hash::make('Admin@2024'),
            ]
        );
        $adminUser->assignRole('admin');

        $this->command->info('Compte Admin créé avec succès.');
        $this->command->info('   Email : ya-consulting@ges-pro.com');
        $this->command->info('   Mot de passe : Admin@2024');
    }
}

