<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

/**
 * Contrôleur gérant l'ensemble de la logique métier liée aux Projets.
 * Permet de lister, créer, afficher, modifier et supprimer des projets.
 */
class ProjectController extends Controller
{
    use AuthorizesRequests;

    /**
     * Affiche la liste des projets avec pagination, filtres et recherche.
     * Accessible par tous les rôles, mais les chefs de projet et les clients ne voient que leurs propres projets.
     *
     * @param Request $request La requête HTTP contenant d'éventuels filtres (status, client_id, year, search)
     * @return \Illuminate\View\View Vue d'index des projets
     */
    public function index(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $query = Project::with(['client', 'expenses', 'payments'])
            ->when($user && $user->hasRole('chef_projet'), fn ($q) =>
                $q->where('created_by', Auth::id())
            )
            ->when($user && $user->hasRole('client'), fn ($q) =>
                $q->where('client_id', Auth::user()->client_id)
            );

        $this->applyProjectFilters($query, $request);

        $projects = $query->latest()->paginate(15)->withQueryString();

        return view('projects.index', [
            'projects' => $projects,
            'clients'  => ($user && $user->hasRole('client')) 
                ? Client::where('id', $user->client_id)->get(['id', 'name']) 
                : Client::orderBy('name')->get(['id', 'name']),
            'filters'  => $request->only(['status', 'client_id', 'year', 'search']),
            'years'    => Project::whereNotNull('start_date')->get()
                ->map(fn(Project $p) => $p->start_date->year)->unique()->sortDesc()->values(),
            'can'      => [
                'create' => $user && $user->hasAnyRole(['admin', 'chef_projet']),
                'edit'   => $user && $user->hasAnyRole(['admin', 'chef_projet']),
            ],
        ]);
    }

    private function applyProjectFilters($query, Request $request): void
    {
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('client_id')) {
            $query->where('client_id', $request->client_id);
        }
        if ($request->filled('year')) {
            $query->whereYear('start_date', $request->year);
        }
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
    }

    public function create()
    {
        $this->authorize('create', Project::class);

        return view('projects.create', [
            'clients' => Client::orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function store(Request $request)
    {
        $this->authorize('create', Project::class);

        $validated = $this->validateProjectRequest($request);

        $validated['budget'] = (float)$validated['budget_labor']
            + (float)$validated['budget_material']
            + (float)$validated['budget_transport']
            + (float)$validated['budget_other'];
        $validated['initial_budget'] = $validated['budget'];

        $project = Project::create([
            ...$validated,
            'created_by' => Auth::id(),
        ]);

        activity()->causedBy(Auth::user())
            ->performedOn($project)
            ->log('Projet créé');

        return redirect()->route('projects.show', $project)
            ->with('success', 'Projet créé avec succès.');
    }

    public function show(Project $project)
    {
        $this->authorize('view', $project);

        $project->load([
            'client',
            'expenses.category',
            'expenses.creator',
            'payments.creator',
            'creator',
        ]);

        $expensesByCategory = $project->expenses
            ->groupBy('category.name')
            ->map(fn ($expenses, $name) => [
                'name'  => $name,
                'color' => $expenses->first()->category->color ?? '#6B7280',
                'total' => $expenses->sum('amount'),
                'count' => $expenses->count(),
            ])->values();

        return view('projects.show', [
            'project'             => $project,
            'expenses_by_category' => $expensesByCategory,
        ]);
    }

    public function edit(Project $project)
    {
        $this->authorize('update', $project);

        return view('projects.edit', [
            'project' => $project->load('client'),
            'clients' => Client::orderBy('name')->get(['id', 'name']),
        ]);
    }

    /**
     * Met à jour les informations du projet dans la base de données.
     * Empêche la modification de certaines données financières sensibles si des dépenses ont déjà été engagées.
     *
     * @param Request $request
     * @param Project $project
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Project $project)
    {
        $this->authorize('update', $project);

        $validated = $this->validateProjectRequest($request);

        // Contrainte de modification si dépenses existantes
        if ($project->hasPendingExpenses()) {
            $startDateReq = \Illuminate\Support\Carbon::parse($request->start_date)->toDateString();
            $startDateProj = \Illuminate\Support\Carbon::parse($project->start_date)->toDateString();

            if (
                (int) $request->client_id !== (int) $project->client_id ||
                $startDateReq !== $startDateProj ||
                (float) $request->budget_labor !== (float) $project->budget_labor ||
                (float) $request->budget_material !== (float) $project->budget_material ||
                (float) $request->budget_transport !== (float) $project->budget_transport ||
                (float) $request->budget_other !== (float) $project->budget_other
            ) {
                return back()->withErrors([
                    'budget' => 'Impossible de modifier le budget, le client ou la date de début'
                        . ' pour un projet ayant des dépenses enregistrées.'
                ]);
            }
        }

        $validated['budget'] = (float)$validated['budget_labor']
            + (float)$validated['budget_material']
            + (float)$validated['budget_transport']
            + (float)$validated['budget_other'];

        $project->update([
            ...$validated,
            'updated_by' => Auth::id(),
        ]);

        activity()->causedBy(Auth::user())
            ->performedOn($project)
            ->log('Projet modifié');

        return redirect()->route('projects.show', $project)
            ->with('success', 'Projet mis à jour.');
    }

    /**
     * Supprime définitivement un projet.
     * La suppression est interdite (bloquée) si le projet contient des dépenses pour garantir l'intégrité financière.
     *
     * @param Project $project
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Project $project)
    {
        $this->authorize('delete', $project);

        if ($project->hasPendingExpenses()) {
            return back()->withErrors([
                'delete' => 'Impossible de supprimer un projet ayant des dépenses enregistrées.'
            ]);
        }

        activity()->causedBy(Auth::user())
            ->performedOn($project)
            ->log('Projet supprimé');

        $project->delete();

        return redirect()->route('projects.index')
            ->with('success', 'Projet supprimé.');
    }

    private function validateProjectRequest(Request $request): array
    {
        return $request->validate([
            'name'              => 'required|string|max:255',
            'client_id'         => 'required|exists:clients,id',
            'description'       => 'nullable|string|max:2000',
            'start_date'        => 'required|date',
            'planned_end_date'  => 'required|date|after_or_equal:start_date',
            'actual_end_date'   => 'required_if:status,termine|nullable|date|after_or_equal:start_date',
            'budget_labor'      => 'required|numeric|min:0',
            'budget_material'   => 'required|numeric|min:0',
            'budget_transport'  => 'required|numeric|min:0',
            'budget_other'      => 'required|numeric|min:0',
            'status'            => 'required|in:en_cours,termine,en_pause',
            'supplier_contact'  => 'nullable|string|max:255',
        ]);
    }
}
