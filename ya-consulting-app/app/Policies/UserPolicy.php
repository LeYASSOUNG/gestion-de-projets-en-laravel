<?php

namespace App\Policies;

use App\Models\User;

/**
 * Policy (Politique d'autorisation) pour le modèle User.
 *
 * Seuls les utilisateurs disposant de la permission 'manage users' (rôle admin)
 * sont autorisés à administrer les comptes de la plateforme.
 */
class UserPolicy
{
    /**
     * L'utilisateur peut-il gérer (créer, éditer, supprimer) d'autres utilisateurs ?
     */
    public function manage(User $user): bool
    {
        return $user->hasPermissionTo('manage users');
    }
}

