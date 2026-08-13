{{-- 
    ==============================================================================
    VUE HISTORIQUE & STATISTIQUES D'ANALYSE — YA CONSULTING
    ==============================================================================
    Module analytique de synthèse :
    - KPIs d'historique : Projets clôturés, Taux de rentabilité moyen, Projets tops & flops.
    - Filtres par client, année et statut.
    - Journal d'activités récentes (Audits Spatie Activitylog).
--}}
<x-app-layout>
    <x-slot name="header">Historique & Statistiques d'Analyse</x-slot>
    <x-slot name="title">Historique & Stats</x-slot>

    <div class="space-y-6">

        <!-- Global Stats Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            
            <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-sm">
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Projets Clôturés</p>
                <h3 class="text-2xl font-extrabold text-[#1e3a8a] mt-1">
                    {{ number_format($stats['completed_projects_count'] ?? 0) }}
                </h3>
                <div class="mt-2 text-[11px] text-slate-500">
                    Total Projets : {{ number_format($stats['total_projects_count'] ?? 0) }}
                </div>
            </div>

            <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-sm">
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Taux de Rentabilité Moyen</p>
                <h3 class="text-2xl font-extrabold text-emerald-600 mt-1">
                    {{ $stats['average_profitability_rate'] ?? 0 }}%
                </h3>
                <div class="mt-2 text-[11px] text-slate-500">Sur l'ensemble des marchés</div>
            </div>

            <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-sm">
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Le Plus Rentable</p>
                <h3 class="text-sm font-bold text-slate-900 truncate mt-1">
                    {{ $stats['most_profitable_project']['name'] ?? 'N/A' }}
                </h3>
                <div class="mt-2 text-[11px] text-emerald-600 font-semibold">
                    +{{ number_format($stats['most_profitable_project']['gross_gain'] ?? 0, 0, ',', ' ') }} FCFA
                </div>
            </div>

            <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-sm">
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Le Moins Rentable</p>
                <h3 class="text-sm font-bold text-slate-900 truncate mt-1">
                    {{ $stats['least_profitable_project']['name'] ?? 'N/A' }}
                </h3>
                <div class="mt-2 text-[11px] text-rose-600 font-semibold">
                    {{ number_format($stats['least_profitable_project']['gross_gain'] ?? 0, 0, ',', ' ') }} FCFA
                </div>
            </div>

        </div>

        <!-- History Projects Table -->
        <div class="bg-white border border-slate-200/80 rounded-2xl shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <h3 class="text-base font-bold text-slate-900">Historique de la Rentabilité par Projet</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 border-b border-slate-200/80 text-slate-500 uppercase tracking-wider
                                  font-semibold">
                        <tr>
                            <th class="px-6 py-4">Projet</th>
                            <th class="px-6 py-4">Client</th>
                            <th class="px-6 py-4">Statut</th>
                            <th class="px-6 py-4 text-right">Budget</th>
                            <th class="px-6 py-4 text-right">Total Dépenses</th>
                            <th class="px-6 py-4 text-right">Gain Brut</th>
                            <th class="px-6 py-4 text-right">Rentabilité</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @forelse($projects as $p)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="px-6 py-4 font-bold text-slate-900">
                                    <a href="{{ route('projects.show', $p['id']) }}" class="hover:text-sky-600">
                                        {{ $p['name'] }}
                                    </a>
                                </td>
                                <td class="px-6 py-4 text-slate-500">{{ $p['client_name'] }}</td>
                                <td class="px-6 py-4">
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-semibold bg-slate-100
                                                 text-slate-700">
                                        {{ $p['status'] }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right font-medium text-slate-700">
                                    {{ number_format($p['budget'], 0, ',', ' ') }} FCFA
                                </td>
                                <td class="px-6 py-4 text-right font-bold text-rose-600">
                                    {{ number_format($p['total_expenses'], 0, ',', ' ') }} FCFA
                                </td>
                                <td class="px-6 py-4 text-right font-bold
                                           {{ $p['gross_gain'] >= 0 ? 'text-emerald-600' : 'text-rose-600' }}">
                                    {{ number_format($p['gross_gain'], 0, ',', ' ') }} FCFA
                                </td>
                                <td class="px-6 py-4 text-right font-bold text-emerald-600">
                                    {{ $p['profitability_rate'] }}%
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center text-slate-400">
                                    Aucune donnée historique disponible.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</x-app-layout>
