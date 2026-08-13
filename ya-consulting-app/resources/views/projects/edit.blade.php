{{-- 
    Vue d'Édition d'un Projet.
    Permet de mettre à jour le statut, le cadrage et les budgets du projet.
    SI des dépenses existent déjà (hasPendingExpenses), le budget et le client sont verrouillés.
--}}
<x-app-layout>
    <x-slot name="header">Modification du Projet : {{ $project->name }}</x-slot>
    <x-slot name="title">Modifier {{ $project->name }}</x-slot>

    <div class="max-w-4xl mx-auto space-y-6"
         x-data="{ 
             labor: {{ old('budget_labor', $project->budget_labor) }}, 
             material: {{ old('budget_material', $project->budget_material) }}, 
             transport: {{ old('budget_transport', $project->budget_transport) }}, 
             other: {{ old('budget_other', $project->budget_other) }},
             get total() { 
                 return (parseFloat(this.labor) || 0) + (parseFloat(this.material) || 0)
                      + (parseFloat(this.transport) || 0) + (parseFloat(this.other) || 0); 
             } 
         }">

        @if($project->hasPendingExpenses())
            <div class="p-4 rounded-2xl bg-amber-500/10 border border-amber-500/20 text-amber-400
                        text-xs flex items-center space-x-3">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333
                             -2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
                <span>
                    <strong>Attention :</strong>
                    Des dépenses ont déjà été validées sur ce projet. Le budget, le client et la date de début
                    sont verrouillés pour garantir l'intégrité comptable.
                </span>
            </div>
        @endif

        <form method="POST" action="{{ route('projects.update', $project->id) }}"
              class="bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-8 shadow-sm space-y-6">
            @csrf
            @method('PUT')

            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Mettre à Jour le Projet</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Identifiant Projet : #{{ $project->id }}</p>
                </div>
                <a href="{{ route('projects.show', $project->id) }}"
                   class="text-xs text-slate-500 hover:text-slate-900 font-medium">&larr; Annuler</a>
            </div>

            <!-- 1. General Info -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                
                <!-- Nom -->
                <div class="sm:col-span-2">
                    <label for="name"
                           class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                        Nom du Projet *
                    </label>
                    <input id="name" type="text" name="name"
                           value="{{ old('name', $project->name) }}" required
                           class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm
                                  text-slate-900 focus:ring-2 focus:ring-sky-500
                                  @error('name') border-rose-500 @enderror">
                    @error('name')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Client (Vérouillé si dépenses) -->
                <div>
                    <label for="client_id"
                           class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                        Client Associé *
                    </label>
                    <select id="client_id" name="client_id" required
                            {{ $project->hasPendingExpenses() ? 'disabled' : '' }}
                            class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm
                                   text-slate-900 focus:ring-2 focus:ring-sky-500 disabled:opacity-50">
                        @foreach($clients as $c)
                            <option value="{{ $c->id }}"
                                {{ old('client_id', $project->client_id) == $c->id ? 'selected' : '' }}>
                                {{ $c->name }}
                            </option>
                        @endforeach
                    </select>
                    @if($project->hasPendingExpenses())
                        <input type="hidden" name="client_id" value="{{ $project->client_id }}">
                    @endif
                </div>

                <!-- Statut -->
                <div>
                    <label for="status"
                           class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                        Statut du Projet *
                    </label>
                    <select id="status" name="status" required
                            class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm
                                   text-slate-900 focus:ring-2 focus:ring-sky-500">
                        <option value="en_cours"
                            {{ old('status', $project->status) === 'en_cours' ? 'selected' : '' }}>
                            En cours
                        </option>
                        <option value="en_pause"
                            {{ old('status', $project->status) === 'en_pause' ? 'selected' : '' }}>
                            En pause
                        </option>
                        <option value="termine"
                            {{ old('status', $project->status) === 'termine' ? 'selected' : '' }}>
                            Terminé
                        </option>
                    </select>
                </div>

                <!-- Dates -->
                <div>
                    <label for="start_date"
                           class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                        Date de Début *
                    </label>
                    <input id="start_date" type="date" name="start_date"
                           value="{{ old('start_date', $project->start_date?->format('Y-m-d')) }}" required
                           {{ $project->hasPendingExpenses() ? 'readonly' : '' }}
                           class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm
                                  text-slate-900 focus:ring-2 focus:ring-sky-500 disabled:opacity-50">
                </div>

                <div>
                    <label for="planned_end_date"
                           class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                        Date Fin Prévisionnelle *
                    </label>
                    <input id="planned_end_date" type="date" name="planned_end_date"
                           value="{{ old('planned_end_date', $project->planned_end_date?->format('Y-m-d')) }}"
                           required
                           class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm
                                  text-slate-900 focus:ring-2 focus:ring-sky-500">
                </div>

                <!-- Date Fin Réelle (Obligatoire si Terminé) -->
                <div>
                    <label for="actual_end_date"
                           class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                        Date Fin Réelle (Requis si Terminé)
                    </label>
                    <input id="actual_end_date" type="date" name="actual_end_date"
                           value="{{ old('actual_end_date', $project->actual_end_date?->format('Y-m-d')) }}"
                           class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm
                                  text-slate-900 focus:ring-2 focus:ring-sky-500
                                  @error('actual_end_date') border-rose-500 @enderror">
                    @error('actual_end_date')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- 2. Ventilation Budgétaire -->
            <div class="pt-6 border-t border-slate-100">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h4 class="text-sm font-bold text-slate-900">Ventilation du Budget (FCFA)</h4>
                    </div>
                    <div class="text-right">
                        <span class="text-xs text-slate-500 block">Budget Total Calculé</span>
                        <span class="text-lg font-extrabold text-emerald-600"
                              x-text="total.toLocaleString('fr-FR') + ' FCFA'"></span>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="budget_labor"
                               class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                            Main d'œuvre
                        </label>
                        <input id="budget_labor" type="number" min="0" step="any"
                               name="budget_labor" x-model="labor" required
                               {{ $project->hasPendingExpenses() ? 'readonly' : '' }}
                               class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm
                                      text-slate-900 focus:ring-2 focus:ring-sky-500 disabled:opacity-50">
                    </div>
                    <div>
                        <label for="budget_material"
                               class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                            Matériel
                        </label>
                        <input id="budget_material" type="number" min="0" step="any"
                               name="budget_material" x-model="material" required
                               {{ $project->hasPendingExpenses() ? 'readonly' : '' }}
                               class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm
                                      text-slate-900 focus:ring-2 focus:ring-sky-500 disabled:opacity-50">
                    </div>
                    <div>
                        <label for="budget_transport"
                               class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                            Transport
                        </label>
                        <input id="budget_transport" type="number" min="0" step="any"
                               name="budget_transport" x-model="transport" required
                               {{ $project->hasPendingExpenses() ? 'readonly' : '' }}
                               class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm
                                      text-slate-900 focus:ring-2 focus:ring-sky-500 disabled:opacity-50">
                    </div>
                    <div>
                        <label for="budget_other"
                               class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                            Autres Coûts
                        </label>
                        <input id="budget_other" type="number" min="0" step="any"
                               name="budget_other" x-model="other" required
                               {{ $project->hasPendingExpenses() ? 'readonly' : '' }}
                               class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm
                                      text-slate-900 focus:ring-2 focus:ring-sky-500 disabled:opacity-50">
                    </div>
                </div>
            </div>

            <!-- 3. Optionnel -->
            <div class="pt-6 border-t border-slate-100 space-y-4">
                <div>
                    <label for="supplier_contact"
                           class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                        Contact Fournisseurs
                    </label>
                    <input id="supplier_contact" type="text" name="supplier_contact"
                           value="{{ old('supplier_contact', $project->supplier_contact) }}"
                           class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm
                                  text-slate-900 focus:ring-2 focus:ring-sky-500">
                </div>

                <div>
                    <label for="description"
                           class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                        Description Détaillée
                    </label>
                    <textarea id="description" name="description" rows="3"
                              class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm
                                     text-slate-900 focus:ring-2 focus:ring-sky-500"
                    >{{ old('description', $project->description) }}</textarea>
                </div>
            </div>

            <!-- Submit -->
            <div class="pt-6 border-t border-slate-100 flex justify-end space-x-3">
                <a href="{{ route('projects.show', $project->id) }}"
                   class="px-5 py-2.5 bg-slate-100 text-slate-700 text-xs font-semibold rounded-xl
                          border border-slate-200">
                    Annuler
                </a>
                <button type="submit"
                        class="px-6 py-2.5 bg-[#0284c7] hover:bg-[#0369a1] text-white font-semibold text-xs
                               rounded-xl shadow-md transition-all">
                    Enregistrer les modifications
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
