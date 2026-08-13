<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Expense;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

/**
 * Contrôleur du Tableau de Bord (Dashboard).
 *
 * Responsable de l'agrégation et du calcul de tous les indicateurs
 * de performance (KPI) affichés sur la page d'accueil de l'application.
 *
 * Adapte automatiquement les données selon le rôle de l'utilisateur connecté :
 * - Administrateur / Collaborateur : vue globale sur tous les projets.
 * - Chef de projet : filtrage strict sur les projets qu'il a créés.
 */
class DashboardController extends Controller
{
    /**
     * Affiche la vue principale du tableau de bord avec les KPIs,
     * les tops/flops de rentabilité et les séries de données pour ApexCharts.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // 1. Filtrage selon les droits du rôle connecté
        $query = Project::query();
        if ($user && $user->hasRole('chef_projet')) {
            $query->where('created_by', $user->id);
        }

        /** @var Collection<int, Project> $projects */
        $projects = $query->with(['expenses.category', 'payments', 'client'])->get();

        // 2. Comptages et répartition par statut
        $totalProjects     = $projects->count();
        $activeProjects    = $projects->where('status', 'en_cours')->count();
        $pausedProjects    = $projects->where('status', 'en_pause')->count();
        $completedProjects = $projects->where('status', 'termine')->count();

        // 3. Agrégations financières globales (Budgets, Paiements encaisés, Dépenses engagées)
        $totalBudget   = (float) $projects->sum('budget');
        $totalPaid     = (float) $projects->sum(fn (Project $p) => $p->total_paid);
        $totalExpenses = (float) $projects->sum(fn (Project $p) => $p->total_expenses);
        
        // CDC §2.3 : Gain Brut = Budget Total - Dépenses Totales
        $totalGain     = $totalBudget - $totalExpenses;

        // 4. Classement par rentabilité et extraction de la liste plate des dépenses
        $sortedProjects = $projects->sortByDesc(fn (Project $p) => $p->gross_gain)->values();
        $allExpenses    = $projects->flatMap->expenses;

        // 5. Envoi des données préparées à la vue Blade 'dashboard'
        return view('dashboard', [
            'stats' => [
                'total_projects'     => $totalProjects,
                'active_projects'    => $activeProjects,
                'paused_projects'    => $pausedProjects,
                'completed_projects' => $completedProjects,
                'total_budget'       => $totalBudget,
                'total_paid'         => $totalPaid,
                'total_expenses'     => $totalExpenses,
                'total_gain'         => $totalGain,
                // CDC §2.4 : Taux rentabilité (%) = (Gain / Budget) × 100
                'profitability_rate' => $totalBudget > 0 ? round(($totalGain / $totalBudget) * 100, 2) : 0,
            ],
            'top_profitable'        => $this->mapProjects($sortedProjects->take(5)),
            'top_least_profitable'  => $this->mapProjects($sortedProjects->reverse()->take(5)->values()),
            'recent_projects'       => $this->mapRecentProjects($projects->sortByDesc('created_at')->take(5)->values()),
            'projects_budget_chart' => $this->mapBudgetChart(
                $projects->where('status', 'en_cours')->sortByDesc('budget')->take(10)->values()
            ),
            'expenses_by_category'  => $this->getCategoryBreakdown($allExpenses),
            'monthly_trend'         => $this->getMonthlyTrend($allExpenses),
        ]);
    }


    /**
     * Formate une collection de projets pour l'affichage dans les tops/flops de rentabilité.
     *
     * @param Collection<int, Project> $projects
     * @return Collection
     */
    private function mapProjects(Collection $projects): Collection
    {
        return $projects->map(fn (Project $p) => [
            'id'            => $p->id,
            'name'          => $p->name,
            'client'        => $p->client->name ?? '-',
            'budget'        => $p->budget,
            'gross_gain'    => $p->gross_gain,
            'profitability' => $p->profitability_rate,
            'status'        => $p->status,
        ]);
    }

    /**
     * Formate la liste des projets les plus récents pour le tableau de bord.
     *
     * @param Collection<int, Project> $projects
     * @return Collection
     */
    private function mapRecentProjects(Collection $projects): Collection
    {
        return $projects->map(fn (Project $p) => [
            'id'             => $p->id,
            'name'           => $p->name,
            'client'         => $p->client->name ?? '-',
            'status'         => $p->status,
            'budget'         => $p->budget,
            'total_expenses' => $p->total_expenses,
            'gross_gain'     => $p->gross_gain,
            'profitability'  => $p->profitability_rate,
            'start_date'     => $p->start_date?->format('d/m/Y') ?? '-',
        ]);
    }

    /**
     * Prépare les données comparatives Budget/Dépenses pour le graphique ApexCharts.
     *
     * @param Collection<int, Project> $projects
     * @return Collection
     */
    private function mapBudgetChart(Collection $projects): Collection
    {
        return $projects->map(fn (Project $p) => [
            'name'     => $p->name,
            'budget'   => $p->budget,
            'expenses' => $p->total_expenses,
        ]);
    }

    /**
     * Aggrège les dépenses par catégorie avec leur couleur et total pour le donut chart ApexCharts.
     *
     * @param Collection<int, Expense> $expenses
     * @return Collection
     */
    private function getCategoryBreakdown(Collection $expenses): Collection
    {
        return $expenses->groupBy('category_id')->map(function (Collection $group) {
            /** @var Expense|null $first */
            $first = $group->first();
            $category = $first?->category;
            return [
                'name'  => $category?->name ?? 'Sans catégorie',
                'color' => $category?->color ?? '#6B7280',
                'total' => (float) $group->sum('amount'),
            ];
        })->sortByDesc('total')->values();
    }

    /**
     * Calcule la tendance mensuelle des dépenses sur les 12 derniers mois décomposée par poste budgétaire.
     *
     * @param Collection<int, Expense> $expenses
     * @return Collection
     */
    private function getMonthlyTrend(Collection $expenses): Collection
    {
        $twelveMonthsAgo = now()->subMonths(12)->startOfMonth();
        $recentExpenses = $expenses->filter(fn (Expense $e) => $e->date && $e->date >= $twelveMonthsAgo);

        return $recentExpenses->groupBy(fn (Expense $e) => $e->date->format('Y-m'))
            ->map(function (Collection $group, string $key) {
                [$year, $month] = explode('-', $key);
                return [
                    'year'        => (int) $year,
                    'month'       => (int) $month,
                    'main_oeuvre' => (float) $group->filter(
                        fn (Expense $e) => $e->category?->parent_type === 'main_oeuvre'
                    )->sum('amount'),
                    'materiel'    => (float) $group->filter(
                        fn (Expense $e) => $e->category?->parent_type === 'materiel'
                    )->sum('amount'),
                    'transport'   => (float) $group->filter(
                        fn (Expense $e) => $e->category?->parent_type === 'transport'
                    )->sum('amount'),
                    'autres'      => (float) $group->filter(
                        fn (Expense $e) => in_array($e->category?->parent_type, ['autres', null], true)
                    )->sum('amount'),
                    'total'       => (float) $group->sum('amount'),
                ];
            })
            ->sortBy(fn (array $item) => $item['year'] * 100 + $item['month'])
            ->values();
    }
}
