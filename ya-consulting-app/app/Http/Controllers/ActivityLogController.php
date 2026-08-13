<?php

namespace App\Http\Controllers;

use App\Models\User;
use Spatie\Activitylog\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Contrôleur du Journal d'Activité (Audit Log).
 *
 * Ce contrôleur est EXCLUSIVEMENT réservé aux Administrateurs.
 * Il affiche l'historique de toutes les actions sensibles enregistrées
 * automatiquement par le package Spatie Laravel Activitylog.
 *
 * Chaque entrée du journal contient :
 * - La description de l'action ("Projet créé", "Dépense supprimée", etc.)
 * - Le nom de l'utilisateur responsable (causer)
 * - Le type et l'ID de l'entité concernée (subject_type / subject_id)
 * - Des propriétés supplémentaires en JSON si ajoutées manuellement
 * - La date et l'heure précise de l'action
 */
class ActivityLogController extends Controller
{
    /**
     * Affiche la liste paginée du journal d'activité.
     *
     * Les entrées sont triées de la plus récente à la plus ancienne.
     * Seules les données nécessaires au frontend sont exposées (pas de surcharge JSON).
     */
    public function index(Request $request)
    {
        /** @var User|null $authUser */
        $authUser = Auth::user();
        abort_unless($authUser?->hasRole('admin'), 403, 'Accès réservé aux administrateurs.');

        $activities = Activity::with('causer')
            ->latest()
            ->paginate(20);

        return view('activity-logs.index', [
            'activities' => $activities,
        ]);
    }
}
