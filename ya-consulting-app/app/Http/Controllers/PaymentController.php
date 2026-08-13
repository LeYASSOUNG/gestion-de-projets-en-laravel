<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Project;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Contrôleur de gestion des Paiements / Encaissements Clients.
 *
 * Permet aux utilisateurs autorisés (Admin, Chef de projet) d'enregistrer
 * et de supprimer des encaissements effectués par les clients sur les projets.
 */
class PaymentController extends Controller
{
    use AuthorizesRequests;

    /**
     * Enregistre un nouveau versement client pour un projet donné.
     *
     * Valide les données saisies, vérifie l'autorisation d'accès au projet,
     * crée l'enregistrement de paiement (montant chiffré) et consigne l'action
     * dans le journal d'audit.
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'project_id'     => 'required|exists:projects,id',
            'amount'         => 'required|numeric|min:0.01',
            'payment_date'   => 'required|date',
            'payment_method' => 'nullable|string|max:255',
            'reference'      => 'nullable|string|max:255',
        ]);

        $project = Project::findOrFail($validated['project_id']);
        $this->authorize('update', $project);

        $payment = Payment::create([
            ...$validated,
            'created_by' => Auth::id(),
        ]);

        activity()->causedBy(Auth::user())
            ->performedOn($project)
            ->log('Paiement client enregistré');

        return redirect()->route('projects.show', $project->id)
            ->with('success', 'Paiement enregistré avec succès.');
    }

    /**
     * Annule/supprime un paiement enregistré.
     *
     * Seuls les utilisateurs autorisés à modifier le projet rattaché peuvent
     * supprimer un encaissement. L'action est journalisée dans le journal d'audit.
     *
     * @param Payment $payment
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Payment $payment)
    {
        $project = $payment->project;
        $this->authorize('update', $project);

        $payment->delete();

        activity()->causedBy(Auth::user())
            ->performedOn($project)
            ->log('Paiement client supprimé');

        return back()->with('success', 'Paiement supprimé.');
    }
}

