<x-app-layout>
    <x-slot name="header">Gestion du Portefeuille Projets</x-slot>
    <x-slot name="title">Liste des Projets</x-slot>

    <div class="space-y-6">

        <!-- Header Actions & Search Bar (Light Theme) -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4
                    bg-white border border-slate-200/80 rounded-2xl p-4 sm:p-6 shadow-sm">
            
            <!-- Dynamic Search & Filters Form -->
            <form method="GET" action="{{ route('projects.index') }}"
                  class="flex flex-wrap items-center gap-3 flex-1">
                <!-- Search text -->
                <div class="relative flex-1 min-w-[200px]">
                    <input type="text" 
                           name="search" 
                           value="{{ $filters['search'] ?? '' }}" 
                           placeholder="Rechercher un projet..." 
                           class="w-full pl-10 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-xl
                                  text-xs text-slate-900 placeholder-slate-400 focus:outline-none
                                  focus:ring-2 focus:ring-sky-500 shadow-xs">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5" fill="none"
                         stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>

                <!-- Statut Filter -->
                <select name="status" onchange="this.form.submit()"
                        class="bg-slate-50 border border-slate-200 text-xs text-slate-700 rounded-xl
                               px-3 py-2 focus:ring-2 focus:ring-sky-500 shadow-xs">
                    <option value="">Tous les statuts</option>
                    <option value="en_cours"
                        {{ ($filters['status'] ?? '') === 'en_cours' ? 'selected' : '' }}>En cours</option>
                    <option value="en_pause"
                        {{ ($filters['status'] ?? '') === 'en_pause' ? 'selected' : '' }}>En pause</option>
                    <option value="termine"
                        {{ ($filters['status'] ?? '') === 'termine' ? 'selected' : '' }}>Terminé</option>
                </select>

                <!-- Client Filter -->
                <select name="client_id" onchange="this.form.submit()"
                        class="bg-slate-50 border border-slate-200 text-xs text-slate-700 rounded-xl
                               px-3 py-2 focus:ring-2 focus:ring-sky-500 shadow-xs">
                    <option value="">Tous les clients</option>
                    @foreach($clients as $c)
                        <option value="{{ $c->id }}"
                            {{ ($filters['client_id'] ?? '') == $c->id ? 'selected' : '' }}>
                            {{ $c->name }}
                        </option>
                    @endforeach
                </select>

                <!-- Year Filter -->
                <select name="year" onchange="this.form.submit()"
                        class="bg-slate-50 border border-slate-200 text-xs text-slate-700 rounded-xl
                               px-3 py-2 focus:ring-2 focus:ring-sky-500 shadow-xs">
                    <option value="">Toutes les années</option>
                    @foreach($years as $y)
                        <option value="{{ $y }}"
                            {{ ($filters['year'] ?? '') == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endforeach
                </select>

                <button type="submit"
                        class="px-3 py-2 bg-slate-100 hover:bg-slate-200 text-xs text-slate-800 font-semibold
                               rounded-xl transition-colors border border-slate-200">
                    Filtrer
                </button>

                @if(!empty(array_filter($filters)))
                    <a href="{{ route('projects.index') }}"
                       class="text-xs text-rose-600 font-medium hover:underline">Réinitialiser</a>
                @endif
            </form>

            <!-- New Project Button -->
            @if($can['create'])
                <a href="{{ route('projects.create') }}"
                   class="px-4 py-2.5 bg-[#0284c7] hover:bg-[#0369a1] text-white font-semibold text-xs
                          rounded-xl shadow-md flex items-center justify-center space-x-2 transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 4v16m8-8H4"/>
                    </svg>
                    <span>Nouveau Projet</span>
                </a>
            @endif
        </div>

        <!-- Projects Table Card (Light Theme) -->
        <div class="bg-white border border-slate-200/80 rounded-2xl shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-100/80 border-b border-slate-200 text-slate-700
                                  uppercase tracking-wider font-semibold">
                        <tr>
                            <th class="px-6 py-4">Nom du Projet</th>
                            <th class="px-6 py-4">Client</th>
                            <th class="px-6 py-4">Statut</th>
                            <th class="px-6 py-4 text-right">Budget Total</th>
                            <th class="px-6 py-4 text-right">Dépenses</th>
                            <th class="px-6 py-4 text-right">Gain Brut</th>
                            <th class="px-6 py-4 text-right">Rentabilité</th>
                            <th class="px-6 py-4 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-800">
                        @forelse($projects as $p)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="px-6 py-4 font-bold text-slate-900">
                                    <a href="{{ route('projects.show', $p->id) }}"
                                       class="hover:text-amber-700 hover:underline">
                                        {{ $p->name }}
                                    </a>
                                    <div class="text-[10px] text-slate-400 font-normal mt-0.5">
                                        Du {{ $p->start_date?->format('d/m/Y') }}
                                        au {{ $p->planned_end_date?->format('d/m/Y') }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-slate-600 font-medium">
                                    {{ $p->client->name ?? '-' }}
                                </td>
                                <td class="px-6 py-4">
                                    @if($p->status === 'en_cours')
                                        <span class="inline-flex items-center px-2.5 py-1 text-[10px] font-bold
                                                     bg-emerald-50 text-emerald-700 border border-emerald-200
                                                     whitespace-nowrap rounded-none">
                                            En cours
                                        </span>
                                    @elseif($p->status === 'en_pause')
                                        <span class="inline-flex items-center px-2.5 py-1 text-[10px] font-bold
                                                     bg-amber-50 text-amber-700 border border-amber-200
                                                     whitespace-nowrap rounded-none">
                                            En pause
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-1 text-[10px] font-bold
                                                     bg-indigo-50 text-indigo-700 border border-indigo-200
                                                     whitespace-nowrap rounded-none">
                                            Terminé
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right font-medium text-slate-800">
                                    {{ number_format($p->budget, 0, ',', ' ') }} FCFA
                                </td>
                                <td class="px-6 py-4 text-right font-extrabold text-rose-700">
                                    {{ number_format($p->total_expenses, 0, ',', ' ') }} FCFA
                                </td>
                                <td class="px-6 py-4 text-right font-extrabold
                                           {{ $p->gross_gain >= 0 ? 'text-amber-800' : 'text-rose-700' }}">
                                    {{ $p->gross_gain >= 0 ? '+' : '' }}
                                    {{ number_format($p->gross_gain, 0, ',', ' ') }} FCFA
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <span class="inline-flex items-center px-2.5 py-1 text-[10px] font-bold
                                                 whitespace-nowrap rounded-none
                                                 {{ $p->profitability_rate >= 0
                                                    ? 'bg-amber-50 text-amber-800 border border-amber-300/60'
                                                    : 'bg-rose-50 text-rose-700 border border-rose-200' }}">
                                        {{ $p->profitability_rate }}%
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <div class="flex items-center justify-center space-x-2">
                                        <a href="{{ route('projects.show', $p->id) }}" title="Voir détails"
                                           class="p-1.5 text-slate-500 hover:text-indigo-600
                                                  hover:bg-slate-100 rounded-lg transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                 viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      stroke-width="2"
                                                      d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268
                                                         2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0
                                                         -8.268-2.943-9.542-7z"/>
                                            </svg>
                                        </a>
                                        @if($can['edit'])
                                            <a href="{{ route('projects.edit', $p->id) }}" title="Modifier"
                                               class="p-1.5 text-slate-500 hover:text-amber-600
                                                      hover:bg-slate-100 rounded-lg transition-colors">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                     viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                          stroke-width="2"
                                                          d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0
                                                             002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828
                                                             15H9v-2.828l8.586-8.586z"/>
                                                </svg>
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-6 py-12 text-center text-slate-400">
                                    Aucun projet trouvé avec les critères sélectionnés.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination Links -->
            @if($projects->hasPages())
                <div class="px-6 py-4 border-t border-slate-100 bg-slate-50">
                    {{ $projects->links() }}
                </div>
            @endif
        </div>

    </div>
</x-app-layout>
