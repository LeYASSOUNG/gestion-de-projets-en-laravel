<x-app-layout>
    <x-slot name="header">Journal Général des Dépenses</x-slot>
    <x-slot name="title">Suivi des Dépenses</x-slot>

    <div class="space-y-6">

        <!-- Search & Filter Card (Light Theme) -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4
                    bg-white border border-slate-200/80 rounded-2xl p-4 sm:p-6 shadow-sm">
            <form method="GET" action="{{ route('expenses.index') }}"
                  class="flex flex-wrap items-center gap-3 flex-1">
                <!-- Search text or numeric amount -->
                <div class="relative flex-1 min-w-[180px]">
                    <input type="text" name="search" value="{{ $filters['search'] ?? '' }}"
                           placeholder="Rechercher par description ou montant..."
                           class="w-full pl-9 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs
                                  text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2
                                  focus:ring-sky-500 shadow-xs">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5" fill="none"
                         stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>

                <!-- Projet -->
                <select name="project_id" onchange="this.form.submit()"
                        class="bg-slate-50 border border-slate-200 text-xs text-slate-700 rounded-xl
                               px-3 py-2 focus:ring-2 focus:ring-sky-500 shadow-xs">
                    <option value="">Tous les projets</option>
                    @foreach($projects as $p)
                        <option value="{{ $p->id }}"
                            {{ ($filters['project_id'] ?? '') == $p->id ? 'selected' : '' }}>
                            {{ $p->name }}
                        </option>
                    @endforeach
                </select>

                <!-- Catégorie -->
                <select name="category_id" onchange="this.form.submit()"
                        class="bg-slate-50 border border-slate-200 text-xs text-slate-700 rounded-xl
                               px-3 py-2 focus:ring-2 focus:ring-sky-500 shadow-xs">
                    <option value="">Toutes les catégories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}"
                            {{ ($filters['category_id'] ?? '') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>

                <!-- Période dates -->
                <input type="date" name="date_from" value="{{ $filters['date_from'] ?? '' }}"
                       class="bg-slate-50 border border-slate-200 text-xs text-slate-700 rounded-xl
                              px-3 py-2 shadow-xs">
                <input type="date" name="date_to" value="{{ $filters['date_to'] ?? '' }}"
                       class="bg-slate-50 border border-slate-200 text-xs text-slate-700 rounded-xl
                              px-3 py-2 shadow-xs">

                <button type="submit"
                        class="px-3 py-2 bg-slate-100 hover:bg-slate-200 text-xs text-slate-800 font-semibold
                               rounded-xl border border-slate-200 transition-colors">
                    Filtrer
                </button>

                @if(!empty(array_filter($filters)))
                    <a href="{{ route('expenses.index') }}"
                       class="text-xs text-rose-600 font-medium hover:underline">Effacer</a>
                @endif
            </form>

            @role('admin|chef_projet')
                <a href="{{ route('expenses.create') }}"
                   class="px-4 py-2.5 bg-[#0284c7] hover:bg-[#0369a1] text-white font-semibold text-xs
                          rounded-xl shadow-md flex items-center justify-center space-x-2 transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 4v16m8-8H4"/>
                    </svg>
                    <span>Nouvelle Dépense</span>
                </a>
            @endrole
        </div>

        <!-- Table Card (Light Theme) -->
        <div class="bg-white border border-slate-200/80 rounded-2xl shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-100/80 border-b border-slate-200 text-slate-700
                                  uppercase tracking-wider font-semibold">
                        <tr>
                            <th class="px-6 py-4">Date</th>
                            <th class="px-6 py-4">Projet</th>
                            <th class="px-6 py-4">Catégorie</th>
                            <th class="px-6 py-4">Description</th>
                            <th class="px-6 py-4 text-right">Montant</th>
                            <th class="px-6 py-4 text-center">Justificatif</th>
                            <th class="px-6 py-4 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-800">
                        @forelse($expenses as $exp)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="px-6 py-4 font-semibold text-slate-900">
                                    {{ $exp->date?->format('d/m/Y') }}
                                </td>
                                <td class="px-6 py-4 font-semibold text-indigo-600">
                                    <a href="{{ route('projects.show', $exp->project_id) }}"
                                       class="hover:underline">
                                        {{ $exp->project->name ?? '-' }}
                                    </a>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="badge-category inline-flex items-center px-2.5 py-1
                                                 text-[11px] font-bold text-white whitespace-nowrap
                                                 shadow-2xs rounded-none"
                                          style="--cat-bg: {{ $exp->category->color ?? '#6B7280' }};">
                                        {{ $exp->category->name ?? 'Non classé' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-slate-500 max-w-xs truncate">
                                    {{ $exp->description ?? 'Aucune description' }}
                                </td>
                                <td class="px-6 py-4 text-right font-extrabold text-rose-600">
                                    {{ number_format($exp->amount, 0, ',', ' ') }} FCFA
                                </td>
                                <td class="px-6 py-4 text-center">
                                    @if($exp->receipt_path)
                                        <a href="{{ route('expenses.receipt', $exp->id) }}" target="_blank"
                                           class="inline-flex items-center space-x-1 text-indigo-600
                                                  hover:text-indigo-800 font-semibold">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor"
                                                 viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      stroke-width="2"
                                                      d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0
                                                         012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0
                                                         01.293.707V19a2 2 0 01-2 2z"/>
                                            </svg>
                                            <span>PDF</span>
                                        </a>
                                    @else
                                        <span class="text-slate-400">-</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-center">
                                    @role('admin|chef_projet')
                                        <div class="flex items-center justify-center space-x-2">
                                            <a href="{{ route('expenses.edit', $exp->id) }}"
                                               class="p-1.5 text-slate-500 hover:text-amber-600
                                                      hover:bg-slate-100 rounded-lg transition-colors"
                                               title="Modifier">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                     viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                          stroke-width="2"
                                                          d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0
                                                             002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828
                                                             15H9v-2.828l8.586-8.586z"/>
                                                </svg>
                                            </a>
                                            <form method="POST"
                                                  action="{{ route('expenses.destroy', $exp->id) }}"
                                                  onsubmit="return confirm('Supprimer cette dépense ?');"
                                                  class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="p-1.5 text-slate-500 hover:text-rose-600
                                                               hover:bg-slate-100 rounded-lg transition-colors"
                                                        title="Supprimer">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                         viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                              stroke-width="2"
                                                              d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862
                                                                 a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4
                                                                 a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    @endrole
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center text-slate-400">
                                    Aucune dépense trouvée.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($expenses->hasPages())
                <div class="px-6 py-4 border-t border-slate-100 bg-slate-50">
                    {{ $expenses->links() }}
                </div>
            @endif
        </div>

    </div>
</x-app-layout>
