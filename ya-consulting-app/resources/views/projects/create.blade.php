{{-- 
    Vue de Création d'un Projet.
    Permet à l'Admin et aux Chefs de Projet de saisir l'identité d'un projet, 
    d'associer un client, de définir les dates clés et la répartition budgétaire par poste.
    Calcul en temps réel du budget total via Alpine.js.
--}}
<x-app-layout>
    <x-slot name="header">Création d'un Nouveau Projet</x-slot>
    <x-slot name="title">Nouveau Projet</x-slot>

    <div class="max-w-4xl mx-auto space-y-6" 
         x-data="{ 
             labor: {{ old('budget_labor', 0) }}, 
             material: {{ old('budget_material', 0) }}, 
             transport: {{ old('budget_transport', 0) }}, 
             other: {{ old('budget_other', 0) }},
             get total() { 
                 return (parseFloat(this.labor) || 0) + (parseFloat(this.material) || 0)
                      + (parseFloat(this.transport) || 0) + (parseFloat(this.other) || 0); 
             } 
         }">
        
        <form method="POST" action="{{ route('projects.store') }}"
              class="bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-8 shadow-sm space-y-6">
            @csrf

            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Identité &amp; Cadrage du Projet</h3>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Remplissez les informations clés et fixez la ventilation budgétaire.
                    </p>
                </div>
                <a href="{{ route('projects.index') }}"
                   class="text-xs text-slate-500 hover:text-slate-900 font-medium">&larr; Annuler</a>
            </div>

            <!-- 1. Informations générales -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                
                <!-- Nom du projet -->
                <div class="sm:col-span-2">
                    <label for="name"
                           class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                        Nom du Projet *
                    </label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required
                           placeholder="Ex: Mission d'audit stratégique 2026"
                           class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm
                                  text-slate-900 focus:outline-none focus:ring-2 focus:ring-sky-500
                                  @error('name') border-rose-500 @enderror">
                    @error('name')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Client -->
                <div>
                    <label for="client_id"
                           class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                        Client Associé *
                    </label>
                    <select id="client_id" name="client_id" required
                            class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm
                                   text-slate-900 focus:outline-none focus:ring-2 focus:ring-sky-500
                                   @error('client_id') border-rose-500 @enderror">
                        <option value="">Sélectionner un client...</option>
                        @foreach($clients as $c)
                            <option value="{{ $c->id }}"
                                {{ old('client_id') == $c->id ? 'selected' : '' }}>
                                {{ $c->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('client_id')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Statut initial -->
                <div>
                    <label for="status"
                           class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                        Statut Initial *
                    </label>
                    <select id="status" name="status" required
                            class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm
                                   text-slate-900 focus:outline-none focus:ring-2 focus:ring-sky-500">
                        <option value="en_cours"
                            {{ old('status', 'en_cours') === 'en_cours' ? 'selected' : '' }}>
                            En cours
                        </option>
                        <option value="en_pause" {{ old('status') === 'en_pause' ? 'selected' : '' }}>
                            En pause
                        </option>
                    </select>
                </div>

                <!-- Date Début -->
                <div>
                    <label for="start_date"
                           class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                        Date de Début *
                    </label>
                    <input id="start_date" type="date" name="start_date"
                           value="{{ old('start_date', date('Y-m-d')) }}" required
                           class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm
                                  text-slate-900 focus:outline-none focus:ring-2 focus:ring-sky-500">
                    @error('start_date')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Date Fin Prévisionnelle -->
                <div>
                    <label for="planned_end_date"
                           class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                        Date de Fin Prévisionnelle *
                    </label>
                    <input id="planned_end_date" type="date" name="planned_end_date"
                           value="{{ old('planned_end_date') }}" required
                           class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm
                                  text-slate-900 focus:outline-none focus:ring-2 focus:ring-sky-500">
                    @error('planned_end_date')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- 2. Ventilation Budgétaire (Exigence Cahier des Charges) -->
            <div class="pt-6 border-t border-slate-100">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h4 class="text-sm font-bold text-slate-900">Ventilation du Budget (FCFA)</h4>
                        <p class="text-xs text-slate-500">Saisissez les 4 postes de coûts initiaux.</p>
                    </div>
                    <div class="text-right">
                        <span class="text-xs text-slate-500 block">Budget Total Calculé</span>
                        <span class="text-lg font-extrabold text-emerald-600"
                              x-text="total.toLocaleString('fr-FR') + ' FCFA'"></span>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Main d'œuvre -->
                    <div>
                        <label for="budget_labor"
                               class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                            Main d'œuvre *
                        </label>
                        <input id="budget_labor" type="number" min="0" step="any"
                               name="budget_labor" x-model="labor" required
                               class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm
                                      text-slate-900 focus:ring-2 focus:ring-sky-500">
                    </div>

                    <!-- Matériel -->
                    <div>
                        <label for="budget_material"
                               class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                            Matériel *
                        </label>
                        <input id="budget_material" type="number" min="0" step="any"
                               name="budget_material" x-model="material" required
                               class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm
                                      text-slate-900 focus:ring-2 focus:ring-sky-500">
                    </div>

                    <!-- Transport -->
                    <div>
                        <label for="budget_transport"
                               class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                            Transport *
                        </label>
                        <input id="budget_transport" type="number" min="0" step="any"
                               name="budget_transport" x-model="transport" required
                               class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm
                                      text-slate-900 focus:ring-2 focus:ring-sky-500">
                    </div>

                    <!-- Autres coûts -->
                    <div>
                        <label for="budget_other"
                               class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                            Autres Coûts *
                        </label>
                        <input id="budget_other" type="number" min="0" step="any"
                               name="budget_other" x-model="other" required
                               class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm
                                      text-slate-900 focus:ring-2 focus:ring-sky-500">
                    </div>
                </div>
            </div>

            <!-- 3. Informations optionnelles -->
            <div class="pt-6 border-t border-slate-100 space-y-4">
                <div>
                    <label for="supplier_contact"
                           class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                        Contact Fournisseurs / Partenaires
                    </label>
                    <input id="supplier_contact" type="text" name="supplier_contact"
                           value="{{ old('supplier_contact') }}"
                           placeholder="Ex: M. Diallo (+221 77 000 00 00)"
                           class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm
                                  text-slate-900 focus:ring-2 focus:ring-sky-500">
                </div>

                <div>
                    <label for="description"
                           class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                        Description Détaillée
                    </label>
                    <textarea id="description" name="description" rows="3"
                              placeholder="Objectifs et livrables attendus..."
                              class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm
                                     text-slate-900 focus:ring-2 focus:ring-sky-500">{{ old('description') }}</textarea>
                </div>
            </div>

            <!-- Validation -->
            <div class="pt-6 border-t border-slate-100 flex justify-end space-x-3">
                <a href="{{ route('projects.index') }}"
                   class="px-5 py-2.5 bg-slate-100 text-slate-700 text-xs font-semibold rounded-xl
                          border border-slate-200">
                    Annuler
                </a>
                <button type="submit"
                        class="px-6 py-2.5 bg-[#0284c7] hover:bg-[#0369a1] text-white font-semibold text-xs
                               rounded-xl shadow-md transition-all">
                    Enregistrer le projet
                </button>
            </div>

        </form>
    </div>
</x-app-layout>
