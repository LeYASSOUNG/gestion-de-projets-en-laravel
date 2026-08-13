{{-- 
    ==============================================================================
    TABLEAU DE BORD PRINCIPAL (DASHBOARD) — YA CONSULTING
    ==============================================================================
    Visualisation en temps réel des indicateurs financiers et opérationnels :
    - 4 Cartes KPI : Portefeuille Projets, Budget Global, Dépenses Engagées, Gain Brut & Rentabilité.
    - Graphiques ApexCharts : Analyse comparative Budgets vs Dépenses & Répartition par Catégorie.
    - Listes & Classements : Top 5 projets les plus bénéficiaires et les moins rentables.
    - Évolution mensuelle des sorties de caisse sur 12 mois décomposée par poste.
--}}
<x-app-layout>
    <x-slot name="header">Tableau de Bord &amp; Indicateurs Financiers</x-slot>
    <x-slot name="title">Tableau de Bord</x-slot>

    <div class="space-y-6">

        <!-- 1. GRILLE DE CARTES KPI PRINCIPALES (Corporate Theme) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            
            <!-- Carte 1 : Projets Total & Statuts -->
            <div class="bg-white border border-slate-200/90 rounded-2xl p-5 shadow-sm
                        hover:shadow-md hover:border-amber-300/60 transition-all relative overflow-hidden">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">
                            Portefeuille Projets
                        </p>
                        <h3 class="text-2xl font-extrabold text-slate-900 mt-1">
                            {{ number_format($stats['total_projects']) }}
                        </h3>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-amber-50 border border-amber-200 flex items-center
                                justify-center text-amber-700 shadow-xs">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2
                                     m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2
                                     v2M7 7h10"/>
                        </svg>
                    </div>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-100 flex items-center space-x-3
                            text-[11px] font-medium text-slate-500">
                    <span class="text-emerald-700 font-semibold">{{ $stats['active_projects'] }} en cours</span>
                    <span>•</span>
                    <span class="text-amber-700 font-semibold">{{ $stats['paused_projects'] }} en pause</span>
                    <span>•</span>
                    <span class="text-indigo-700 font-semibold">{{ $stats['completed_projects'] }} terminés</span>
                </div>
            </div>

            <!-- Carte 2 : Total Encaissé (Revenus) -->
            <div class="bg-white border border-slate-200/90 rounded-2xl p-5 shadow-sm
                        hover:shadow-md hover:border-amber-300/60 transition-all relative overflow-hidden">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Encaissé</p>
                        <h3 class="text-2xl font-extrabold text-emerald-700 mt-1">
                            {{ number_format($stats['total_paid'], 0, ',', ' ') }} FCFA
                        </h3>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-emerald-50 border border-emerald-200 flex items-center
                                justify-center text-emerald-700 shadow-xs">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11
                                     0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1
                                     M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-100 text-[11px] text-slate-500">
                    Budget contractuel total :
                    <strong class="text-slate-800">
                        {{ number_format($stats['total_budget'], 0, ',', ' ') }} FCFA
                    </strong>
                </div>
            </div>

            <!-- Carte 3 : Total Dépenses Engagées -->
            <div class="bg-white border border-slate-200/90 rounded-2xl p-5 shadow-sm
                        hover:shadow-md hover:border-amber-300/60 transition-all relative overflow-hidden">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">
                            Sorties / Dépenses
                        </p>
                        <h3 class="text-2xl font-extrabold text-rose-700 mt-1">
                            {{ number_format($stats['total_expenses'], 0, ',', ' ') }} FCFA
                        </h3>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-rose-50 border border-rose-200 flex items-center
                                justify-center text-rose-700 shadow-xs">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"/>
                        </svg>
                    </div>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-100 text-[11px] text-slate-500">
                    Traçabilité complète des factures et pièces
                </div>
            </div>

            <!-- Carte 4 : Gain Brut & Taux de Rentabilité (Or Prestige) -->
            <div class="bg-white border border-slate-200/90 rounded-2xl p-5 shadow-sm
                        hover:shadow-md hover:border-amber-300/60 transition-all relative overflow-hidden">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Gain Brut Global</p>
                        <h3 class="text-2xl font-extrabold
                                   {{ $stats['total_gain'] >= 0 ? 'text-amber-800' : 'text-rose-700' }} mt-1">
                            {{ number_format($stats['total_gain'], 0, ',', ' ') }} FCFA
                        </h3>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-amber-50 border border-amber-200 flex items-center
                                justify-center text-amber-700 shadow-xs">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                        </svg>
                    </div>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px]">
                    <span class="text-slate-500">Taux de rentabilité :</span>
                    <span class="px-2 py-0.5 rounded-full font-bold
                                 {{ $stats['profitability_rate'] >= 0
                                    ? 'bg-amber-50 text-amber-800 border border-amber-300/60'
                                    : 'bg-rose-50 text-rose-700 border border-rose-200' }}">
                        {{ $stats['profitability_rate'] }}%
                    </span>
                </div>
            </div>
        </div>

        <!-- 2. GRAPHIQUES DECISIONNELS APEXCHARTS (Corporate Theme) -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            <!-- Graphique 1 : Évolution mensuelle des dépenses -->
            <div class="lg:col-span-2 bg-white border border-slate-200/90 rounded-2xl p-6 shadow-sm">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">
                            Évolution des Dépenses (12 derniers mois)
                        </h3>
                        <p class="text-xs text-slate-500">Répartition mensuelle par type de coût</p>
                    </div>
                </div>
                <div id="monthlyTrendChart" class="h-72"></div>
            </div>

            <!-- Graphique 2 : Répartition par Catégories -->
            <div class="bg-white border border-slate-200/90 rounded-2xl p-6 shadow-sm flex flex-col justify-between">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Répartition par Catégorie</h3>
                    <p class="text-xs text-slate-500 mb-4">Part de chaque poste budgétaire</p>
                </div>
                <div id="categoryDonutChart" class="h-64 flex items-center justify-center"></div>
            </div>
        </div>

        <!-- 3. DEUX CARTES DE SYNTHÈSE (Top 5 Rentables & Derniers Projets) -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            
            <!-- Carte Synthèse 1 : Top 5 des Projets les plus rentables -->
            <div class="bg-white border border-slate-200/90 rounded-2xl p-6 shadow-sm">
                <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                    <div class="flex items-center space-x-2">
                        <div class="w-2.5 h-2.5 rounded-full bg-[#d4b154]"></div>
                        <h3 class="text-base font-bold text-slate-900">Top 5 Projets les Plus Rentables</h3>
                    </div>
                </div>
                <div class="overflow-x-auto mt-4">
                    <table class="w-full text-left text-xs">
                        <thead class="text-slate-500 uppercase tracking-wider font-semibold
                                      border-b border-slate-100">
                            <tr>
                                <th class="pb-3">Projet</th>
                                <th class="pb-3">Client</th>
                                <th class="pb-3 text-right">Gain Brut</th>
                                <th class="pb-3 text-right">Rentabilité</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($top_profitable as $proj)
                                <tr class="hover:bg-slate-50 transition-colors">
                                    <td class="py-3 font-semibold text-slate-900 max-w-[180px] truncate">
                                        <a href="{{ route('projects.show', $proj['id']) }}"
                                           class="hover:underline hover:text-amber-700">
                                            {{ $proj['name'] }}
                                        </a>
                                    </td>
                                    <td class="py-3 text-slate-500">{{ $proj['client'] }}</td>
                                    <td class="py-3 text-right font-extrabold text-amber-800">
                                        +{{ number_format($proj['gross_gain'], 0, ',', ' ') }} FCFA
                                    </td>
                                    <td class="py-3 text-right">
                                        <span class="px-2 py-0.5 rounded-md text-[10px] font-extrabold
                                                     bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            {{ number_format($proj['profitability'], 1) }}%
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-8 text-center text-slate-400">
                                        Aucun projet disponible.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Carte Synthèse 2 : Derniers Projets Créés -->
            <div class="bg-white border border-slate-200/90 rounded-2xl p-6 shadow-sm">
                <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                    <div class="flex items-center space-x-2">
                        <div class="w-2.5 h-2.5 rounded-full bg-indigo-600"></div>
                        <h3 class="text-base font-bold text-slate-900">Derniers Projets Créés</h3>
                    </div>
                    <a href="{{ route('projects.index') }}"
                       class="text-xs text-amber-700 font-semibold hover:underline">
                        Voir tout &rarr;
                    </a>
                </div>
                <div class="overflow-x-auto mt-4">
                    <table class="w-full text-left text-xs">
                        <thead class="text-slate-500 uppercase tracking-wider font-semibold
                                      border-b border-slate-100">
                            <tr>
                                <th class="pb-3">Projet</th>
                                <th class="pb-3">Statut</th>
                                <th class="pb-3 text-right">Budget</th>
                                <th class="pb-3 text-right">Dépenses</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($recent_projects as $p)
                                <tr class="hover:bg-slate-50 transition-colors">
                                    <td class="py-3 font-semibold text-slate-900 max-w-[180px] truncate">
                                        <a href="{{ route('projects.show', $p['id']) }}"
                                           class="hover:underline hover:text-amber-700">
                                            {{ $p['name'] }}
                                        </a>
                                    </td>
                                    <td class="py-3">
                                        <span class="inline-flex items-center px-2 py-0.5 text-[10px] font-bold
                                                     border uppercase whitespace-nowrap rounded-none
                                            {{ $p['status'] === 'en_cours'
                                               ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : '' }}
                                            {{ $p['status'] === 'en_pause'
                                               ? 'bg-amber-50 text-amber-700 border-amber-200' : '' }}
                                            {{ $p['status'] === 'termine'
                                               ? 'bg-indigo-50 text-indigo-700 border-indigo-200' : '' }}">
                                            {{ str_replace('_', ' ', $p['status']) }}
                                        </span>
                                    </td>
                                    <td class="py-3 text-right font-semibold text-slate-700">
                                        {{ number_format($p['budget'], 0, ',', ' ') }} FCFA
                                    </td>
                                    <td class="py-3 text-right font-extrabold text-rose-700">
                                        {{ number_format($p['total_expenses'], 0, ',', ' ') }} FCFA
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-8 text-center text-slate-400">
                                        Aucun projet enregistré.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

    <!-- Data Injection for ApexCharts -->
    <script id="dashboard-monthly-trend-data" type="application/json">
        {!! json_encode($monthly_trend ?? []) !!}
    </script>
    <script id="dashboard-category-breakdown-data" type="application/json">
        {!! json_encode($expenses_by_category ?? []) !!}
    </script>

    <!-- ApexCharts Setup Script for Corporate Gold & Navy Theme -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const trendDataElement = document.getElementById('dashboard-monthly-trend-data');
            const categoryDataElement = document.getElementById('dashboard-category-breakdown-data');

            const monthlyTrendData = trendDataElement ? JSON.parse(trendDataElement.textContent) : [];
            const categoryBreakdownData = categoryDataElement ? JSON.parse(categoryDataElement.textContent) : [];

            // 1. Monthly Trend Bar Chart (Corporate Gold & Navy Colors)
            const trendCategories = monthlyTrendData.map(item => item.month);
            const laborData = monthlyTrendData.map(item => item.main_oeuvre);
            const materialData = monthlyTrendData.map(item => item.materiel);
            const transportData = monthlyTrendData.map(item => item.transport);
            const otherData = monthlyTrendData.map(item => item.autres);

            const trendOptions = {
                chart: {
                    type: 'bar',
                    height: 280,
                    stacked: true,
                    toolbar: { show: false },
                    fontFamily: 'Inter, sans-serif'
                },
                series: [
                    { name: "Main d'œuvre", data: laborData },
                    { name: "Matériel", data: materialData },
                    { name: "Transport", data: transportData },
                    { name: "Autres", data: otherData }
                ],
                colors: ['#D4B154', '#10B981', '#6366F1', '#F43F5E'],
                plotOptions: {
                    bar: { borderRadius: 4, columnWidth: '45%' }
                },
                xaxis: {
                    categories: trendCategories,
                    labels: { style: { colors: '#64748b', fontSize: '11px' } },
                    axisBorder: { show: false },
                    axisTicks: { show: false }
                },
                yaxis: {
                    labels: {
                        style: { colors: '#64748b', fontSize: '11px' },
                        formatter: val => (val / 1000).toFixed(0) + 'k'
                    }
                },
                grid: { borderColor: '#f1f5f9', strokeDashArray: 4 },
                legend: { labels: { colors: '#334155' }, position: 'top' },
                tooltip: { theme: 'light' }
            };

            const trendChart = new ApexCharts(document.querySelector("#monthlyTrendChart"), trendOptions);
            trendChart.render();

            // 2. Category Breakdown Donut Chart (Corporate Colors)
            const categoryLabels = categoryBreakdownData.map(item => item.name);
            const categorySeries = categoryBreakdownData.map(item => item.total);

            const donutOptions = {
                chart: {
                    type: 'donut',
                    height: 260,
                    fontFamily: 'Inter, sans-serif'
                },
                series: categorySeries.length ? categorySeries : [1],
                labels: categoryLabels.length ? categoryLabels : ['Aucune donnée'],
                colors: ['#D4B154', '#10B981', '#6366F1', '#F43F5E', '#8B5CF6', '#06B6D4'],
                legend: { position: 'bottom', labels: { colors: '#334155' } },
                dataLabels: { enabled: false },
                stroke: { colors: ['#ffffff'], width: 2 },
                tooltip: { theme: 'light' }
            };

            const donutChart = new ApexCharts(document.querySelector("#categoryDonutChart"), donutOptions);
            donutChart.render();
        });
    </script>
</x-app-layout>
