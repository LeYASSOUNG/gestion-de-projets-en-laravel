{{-- 
    ==============================================================================
    VUE DE DÉTAILS D'UN PROJET — YA CONSULTING
    ==============================================================================
    Affichage complet de la fiche d'un projet :
    - En-tête avec statut, client attribué et boutons d'actions (Saisie dépense, paiement, édition, suppression).
    - Métriques financières : Budget total, Dépenses engagées, Total encaissé, Gain brut et Taux de rentabilité.
    - Ventilation du budget par poste (Main d'œuvre, Matériel, Transport, Autres).
    - Table des dépenses enregistrées avec lien de téléchargement du justificatif PDF/image.
    - Historique des encaissements / règlements clients.
    - Modales Alpine.js pour la saisie rapide de paiement et la confirmation de suppression.
--}}
<x-app-layout>
    <x-slot name="header">Détail du Projet : {{ $project->name }}</x-slot>
    <x-slot name="title">{{ $project->name }}</x-slot>

    <div class="space-y-6" x-data="{ addPaymentOpen: false, deleteProjectOpen: false }">

        <!-- Header Card (Light Theme) -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-sm flex flex-col
                    sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <div class="flex items-center space-x-3">
                    <h2 class="text-xl font-extrabold text-slate-900">{{ $project->name }}</h2>
                    @if($project->status === 'en_cours')
                        <span class="inline-flex items-center px-3 py-1 text-xs font-bold bg-emerald-50
                                     text-emerald-700 border border-emerald-200 whitespace-nowrap rounded-none">
                            En cours
                        </span>
                    @elseif($project->status === 'en_pause')
                        <span class="inline-flex items-center px-3 py-1 text-xs font-bold bg-amber-50
                                     text-amber-700 border border-amber-200 whitespace-nowrap rounded-none">
                            En pause
                        </span>
                    @else
                        <span class="inline-flex items-center px-3 py-1 text-xs font-bold bg-indigo-50
                                     text-indigo-700 border border-indigo-200 whitespace-nowrap rounded-none">
                            Terminé
                        </span>
                    @endif
                </div>
                <p class="text-xs text-slate-500 mt-1">
                    Client : <strong class="text-indigo-600">{{ $project->client->name ?? '-' }}</strong> | 
                    Période : <strong>{{ $project->start_date?->format('d/m/Y') }}</strong>
                    au <strong>{{ $project->planned_end_date?->format('d/m/Y') }}</strong>
                </p>
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center space-x-2">
                @role('admin|chef_projet')
                    <a href="{{ route('expenses.create-for-project', $project->id) }}"
                       class="px-4 py-2 bg-[#0284c7] hover:bg-[#0369a1] text-white text-xs font-semibold
                              rounded-xl shadow-sm flex items-center space-x-1.5 transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 4v16m8-8H4"/>
                        </svg>
                        <span>Ajouter Dépense</span>
                    </a>

                    <button @click="addPaymentOpen = true"
                            class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs
                                   font-semibold rounded-xl shadow-sm flex items-center space-x-1.5 transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11
                                     0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1
                                     M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>Saisir Paiement</span>
                    </button>

                    <a href="{{ route('projects.edit', $project->id) }}"
                       class="p-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl transition-colors
                              border border-slate-200"
                       title="Modifier le projet">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414
                                     a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                    </a>

                    @if(!$project->hasPendingExpenses())
                        <button @click="deleteProjectOpen = true"
                                class="p-2 bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200
                                       rounded-xl transition-colors"
                                title="Supprimer le projet">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5
                                         7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                        </button>
                    @endif
                @endrole
            </div>
        </div>

        <!-- Financial KPIs Grid (Light Theme) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            
            <!-- Budget Fixé -->
            <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-sm">
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Budget Fixé</p>
                <h3 class="text-xl font-extrabold text-slate-900 mt-1">
                    {{ number_format($project->budget, 0, ',', ' ') }} FCFA
                </h3>
                <div class="mt-2 text-[11px] text-slate-500">
                    Initial : {{ number_format($project->initial_budget, 0, ',', ' ') }} FCFA
                </div>
            </div>

            <!-- Total Encaissé -->
            <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-sm">
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Encaissé par Client</p>
                <h3 class="text-xl font-extrabold text-emerald-600 mt-1">
                    {{ number_format($project->total_paid, 0, ',', ' ') }} FCFA
                </h3>
                <div class="mt-2 text-[11px] text-amber-600 font-semibold">
                    Reste à payer : {{ number_format($project->balance_due, 0, ',', ' ') }} FCFA
                </div>
            </div>

            <!-- Total Dépenses Engagées -->
            <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-sm">
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Dépenses Engagées</p>
                <h3 class="text-xl font-extrabold text-rose-600 mt-1">
                    {{ number_format($project->total_expenses, 0, ',', ' ') }} FCFA
                </h3>
                @php
                    $ratio = $project->budget > 0
                        ? round(($project->total_expenses / $project->budget) * 100)
                        : 0;
                @endphp
                <div class="mt-2 text-[11px] text-slate-500">
                    Consommation du budget :
                    <strong class="{{ $ratio > 100 ? 'text-rose-600' : 'text-slate-800' }}">
                        {{ $ratio }}%
                    </strong>
                </div>
            </div>

            <!-- Gain Brut / Perte -->
            <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-sm">
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Gain Brut / Marge</p>
                <h3 class="text-xl font-extrabold
                           {{ $project->gross_gain >= 0 ? 'text-indigo-600' : 'text-rose-600' }} mt-1">
                    {{ number_format($project->gross_gain, 0, ',', ' ') }} FCFA
                </h3>
                <div class="mt-2 flex items-center justify-between text-[11px]">
                    <span class="text-slate-500">Rentabilité :</span>
                    <span class="px-2 py-0.5 rounded-full font-bold
                                 {{ $project->profitability_rate >= 0
                                    ? 'bg-emerald-50 text-emerald-700 border border-emerald-200'
                                    : 'bg-rose-50 text-rose-700 border border-rose-200' }}">
                        {{ $project->profitability_rate }}%
                    </span>
                </div>
            </div>
        </div>

        <!-- Budget Breakdown vs Expenses (Light Theme) -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-sm">
            <h3 class="text-base font-bold text-slate-900 mb-4">
                Ventilation par Poste de Coût (Dépenses vs Budget)
            </h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                
                <!-- Main d'oeuvre -->
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                    <div class="flex items-center justify-between text-xs mb-1">
                        <span class="text-slate-600 font-semibold">Main d'œuvre</span>
                        <span class="text-indigo-600 font-bold">
                            {{ number_format($project->expenses_labor, 0, ',', ' ') }}
                            / {{ number_format($project->budget_labor, 0, ',', ' ') }}
                        </span>
                    </div>
                    @php
                        $pLabor = $project->budget_labor > 0
                            ? min(100, round(($project->expenses_labor / $project->budget_labor) * 100))
                            : 0;
                    @endphp
                    <div class="w-full h-2 bg-slate-200 rounded-full overflow-hidden mt-2">
                        <div class="h-full bg-indigo-600 rounded-full"
                             style="--pct: {{ $pLabor }}%; width: var(--pct);"></div>
                    </div>
                </div>

                <!-- Matériel -->
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                    <div class="flex items-center justify-between text-xs mb-1">
                        <span class="text-slate-600 font-semibold">Matériel</span>
                        <span class="text-emerald-600 font-bold">
                            {{ number_format($project->expenses_material, 0, ',', ' ') }}
                            / {{ number_format($project->budget_material, 0, ',', ' ') }}
                        </span>
                    </div>
                    @php
                        $pMat = $project->budget_material > 0
                            ? min(100, round(($project->expenses_material / $project->budget_material) * 100))
                            : 0;
                    @endphp
                    <div class="w-full h-2 bg-slate-200 rounded-full overflow-hidden mt-2">
                        <div class="h-full bg-emerald-600 rounded-full"
                             style="--pct: {{ $pMat }}%; width: var(--pct);"></div>
                    </div>
                </div>

                <!-- Transport -->
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                    <div class="flex items-center justify-between text-xs mb-1">
                        <span class="text-slate-600 font-semibold">Transport</span>
                        <span class="text-amber-600 font-bold">
                            {{ number_format($project->expenses_transport, 0, ',', ' ') }}
                            / {{ number_format($project->budget_transport, 0, ',', ' ') }}
                        </span>
                    </div>
                    @php
                        $pTrans = $project->budget_transport > 0
                            ? min(100, round(($project->expenses_transport / $project->budget_transport) * 100))
                            : 0;
                    @endphp
                    <div class="w-full h-2 bg-slate-200 rounded-full overflow-hidden mt-2">
                        <div class="h-full bg-amber-500 rounded-full"
                             style="--pct: {{ $pTrans }}%; width: var(--pct);"></div>
                    </div>
                </div>

                <!-- Autres -->
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                    <div class="flex items-center justify-between text-xs mb-1">
                        <span class="text-slate-600 font-semibold">Autres Coûts</span>
                        <span class="text-purple-600 font-bold">
                            {{ number_format($project->expenses_other, 0, ',', ' ') }}
                            / {{ number_format($project->budget_other, 0, ',', ' ') }}
                        </span>
                    </div>
                    @php
                        $pOth = $project->budget_other > 0
                            ? min(100, round(($project->expenses_other / $project->budget_other) * 100))
                            : 0;
                    @endphp
                    <div class="w-full h-2 bg-slate-200 rounded-full overflow-hidden mt-2">
                        <div class="h-full bg-purple-600 rounded-full"
                             style="--pct: {{ $pOth }}%; width: var(--pct);"></div>
                    </div>
                </div>

            </div>
        </div>

        <!-- Tables Sections (Dépenses et Encaissements) -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            
            <!-- Table Dépenses -->
            <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-sm space-y-4">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <h3 class="text-base font-bold text-slate-900">
                        Journal des Dépenses ({{ $project->expenses->count() }})
                    </h3>
                    @role('admin|chef_projet')
                        <a href="{{ route('expenses.create-for-project', $project->id) }}"
                           class="text-xs text-indigo-600 hover:text-indigo-800 font-semibold">
                            + Ajouter
                        </a>
                    @endrole
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="text-slate-600 border-b border-slate-100">
                            <tr>
                                <th class="pb-2 font-semibold">Date</th>
                                <th class="pb-2 font-semibold">Catégorie</th>
                                <th class="pb-2 font-semibold text-right">Montant</th>
                                <th class="pb-2 font-semibold text-center">Justificatif</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-800">
                            @forelse($project->expenses as $exp)
                                <tr class="hover:bg-slate-50 transition-colors">
                                    <td class="py-2.5 font-medium text-slate-800">
                                        {{ $exp->date?->format('d/m/Y') }}
                                    </td>
                                    <td class="py-2.5">
                                        <span class="badge-category inline-flex items-center px-2 py-0.5
                                                     text-[10px] font-bold text-white whitespace-nowrap
                                                     rounded-none"
                                              style="--cat-bg: {{ $exp->category->color ?? '#4B5563' }};">
                                            {{ $exp->category->name ?? 'Général' }}
                                        </span>
                                    </td>
                                    <td class="py-2.5 text-right font-bold text-rose-600">
                                        {{ number_format($exp->amount, 0, ',', ' ') }} FCFA
                                    </td>
                                    <td class="py-2.5 text-center">
                                        @if($exp->receipt_path)
                                            <a href="{{ route('expenses.receipt', $exp->id) }}" target="_blank"
                                               class="text-indigo-600 hover:underline text-[11px] font-semibold">
                                                Voir PDF
                                            </a>
                                        @else
                                            <span class="text-slate-400">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-6 text-center text-slate-400">
                                        Aucune dépense enregistrée.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Table Encaissements Clients -->
            <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-sm space-y-4">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <h3 class="text-base font-bold text-slate-900">
                        Règlements Client ({{ $project->payments->count() }})
                    </h3>
                    @role('admin|chef_projet')
                        <button @click="addPaymentOpen = true"
                                class="text-xs text-emerald-600 hover:text-emerald-800 font-semibold">
                            + Saisir Paiement
                        </button>
                    @endrole
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="text-slate-600 border-b border-slate-100">
                            <tr>
                                <th class="pb-2 font-semibold">Date</th>
                                <th class="pb-2 font-semibold">Mode / Réf</th>
                                <th class="pb-2 font-semibold text-right">Montant Encaissé</th>
                                <th class="pb-2 font-semibold text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-800">
                            @forelse($project->payments as $pay)
                                <tr class="hover:bg-slate-50 transition-colors">
                                    <td class="py-2.5 font-medium text-slate-800">
                                        {{ $pay->date?->format('d/m/Y') }}
                                    </td>
                                    <td class="py-2.5 text-slate-500">
                                        {{ strtoupper($pay->payment_method) }}
                                        {{ $pay->reference ? "({$pay->reference})" : '' }}
                                    </td>
                                    <td class="py-2.5 text-right font-bold text-emerald-600">
                                        +{{ number_format($pay->amount, 0, ',', ' ') }} FCFA
                                    </td>
                                    <td class="py-2.5 text-center">
                                        @role('admin|chef_projet')
                                            <form method="POST"
                                                  action="{{ route('payments.destroy', $pay->id) }}"
                                                  onsubmit="return confirm('Supprimer ce paiement ?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="text-rose-600 hover:text-rose-800 text-[11px]
                                                               font-medium">
                                                    Supprimer
                                                </button>
                                            </form>
                                        @endrole
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-6 text-center text-slate-400">
                                        Aucun règlement client enregistré.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

        <!-- MODAL : SAISIR UN PAIEMENT (Light Theme) -->
        <div x-show="addPaymentOpen"
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm"
             style="display: none;">
            <div class="bg-white border border-slate-200 rounded-2xl p-6 max-w-md w-full shadow-2xl space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <h3 class="text-base font-bold text-slate-900">Saisir un Règlement Client</h3>
                    <button @click="addPaymentOpen = false"
                            class="text-slate-400 hover:text-slate-600 text-xl font-bold">&times;</button>
                </div>

                <form method="POST" action="{{ route('payments.store') }}" class="space-y-4">
                    @csrf
                    <input type="hidden" name="project_id" value="{{ $project->id }}">

                    <div>
                        <label for="amount"
                               class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">
                            Montant (FCFA) *
                        </label>
                        <input id="amount" type="number" min="0" step="any" name="amount" required
                               placeholder="Ex: 500000"
                               class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm
                                      text-slate-900 focus:ring-2 focus:ring-emerald-600 focus:outline-none">
                    </div>

                    <div>
                        <label for="payment_date"
                               class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">
                            Date d'encaissement *
                        </label>
                        <input id="payment_date" type="date" name="payment_date"
                               value="{{ date('Y-m-d') }}" required
                               class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm
                                      text-slate-900 focus:ring-2 focus:ring-emerald-600 focus:outline-none">
                    </div>

                    <div>
                        <label for="payment_method"
                               class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">
                            Mode de règlement *
                        </label>
                        <select id="payment_method" name="payment_method" required
                                class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm
                                       text-slate-900 focus:ring-2 focus:ring-emerald-600 focus:outline-none">
                            <option value="virement">Virement bancaire</option>
                            <option value="cheque">Chèque bancaire</option>
                            <option value="especes">Espèces</option>
                            <option value="autre">Autre</option>
                        </select>
                    </div>

                    <div>
                        <label for="reference"
                               class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">
                            Référence / N° Bordereau
                        </label>
                        <input id="reference" type="text" name="reference" placeholder="Ex: VIR-849204"
                               class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm
                                      text-slate-900 focus:ring-2 focus:ring-emerald-600 focus:outline-none">
                    </div>

                    <div class="pt-4 flex justify-end space-x-2">
                        <button type="button" @click="addPaymentOpen = false"
                                class="px-4 py-2 bg-slate-100 text-slate-700 text-xs font-semibold rounded-xl
                                       border border-slate-200">
                            Annuler
                        </button>
                        <button type="submit"
                                class="px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs
                                       font-semibold rounded-xl shadow-sm">
                            Enregistrer le paiement
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</x-app-layout>
