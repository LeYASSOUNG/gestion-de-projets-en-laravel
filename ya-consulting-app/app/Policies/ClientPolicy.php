<?php

namespace App\Policies;

use App\Models\Client;
use App\Models\User;

/**
 * Policy (Politique d'autorisation) pour le modèle Client.
 *
 * Définit les autorisations pour l'affichage, la création, l'édition
 * et la suppression des clients de YA CONSULTING via Spatie Permission.
 */
class ClientPolicy
{
    /**
     * L'utilisateur peut-il consulter la liste des clients ?
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('view clients');
    }

    /**
     * L'utilisateur peut-il voir les détails d'un client spécifique ?
     */
    public function view(User $user, Client $client): bool
    {
        return $user->hasPermissionTo('view clients');
    }

    /**
     * L'utilisateur peut-il créer une nouvelle fiche client ?
     */
    public function create(User $user): bool
    {
        return $user->hasPermissionTo('create clients');
    }

    /**
     * L'utilisateur peut-il modifier un client existant ?
     */
    public function update(User $user, Client $client): bool
    {
        return $user->hasPermissionTo('edit clients');
    }

    /**
     * L'utilisateur peut-il supprimer un client ?
     * Note: la suppression est bloquée dans le contrôleur s'il a des projets.
     */
    public function delete(User $user, Client $client): bool
    {
        return $user->hasPermissionTo('delete clients');
    }
}

