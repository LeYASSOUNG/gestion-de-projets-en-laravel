{{-- 
    Vue de Gestion des Catégories de Dépenses.
    Accessible uniquement aux Administrateurs pour classifier les postes budgétaires.
    Utilise Alpine.js pour la gestion réactive de la modale de création.
--}}
<x-app-layout>
    <x-slot name="header">Catégories de Dépenses</x-slot>
    <x-slot name="title">Catégories</x-slot>

    <div class="space-y-6" x-data="{ createOpen: false }">
        {{-- En-tête de la page avec bouton d'ouverture de la modale --}}
        <div class="flex items-center justify-between bg-white border border-slate-200/80 rounded-2xl p-4 sm:p-6
                    shadow-sm">
            <div>
                <h3 class="text-base font-bold text-slate-900">Gestion des Catégories</h3>
                <p class="text-xs text-slate-500">Classifiez vos dépenses par poste budgétaire parent.</p>
            </div>
            <button @click="createOpen = true"
                    class="px-4 py-2.5 bg-[#0284c7] hover:bg-[#0369a1] text-white font-semibold text-xs
                           rounded-xl shadow-md flex items-center space-x-2 transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                <span>Nouvelle Catégorie</span>
            </button>
        </div>

        {{-- Grille des cartes représentant chaque catégorie de dépense --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($categories as $cat)
                <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-sm hover:shadow-md
                            transition-shadow flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        {{-- Pastille de couleur d'identification de la catégorie --}}
                        <div class="badge-category w-5 h-5 rounded-full shadow-xs flex-shrink-0"
                             style="--cat-bg: {{ $cat->color ?? '#0284c7' }};"></div>
                        <div>
                            <h4 class="text-sm font-bold text-slate-900">{{ $cat->name }}</h4>
                            <p class="text-[11px] text-slate-500">
                                Poste : <span class="text-indigo-600 font-semibold">{{ $cat->parent_type_label }}</span>
                            </p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-2">
                        {{-- Nombre de dépenses rattachées à cette catégorie --}}
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-slate-100 text-slate-700
                                     border border-slate-200">
                            {{ $cat->expenses_count ?? $cat->expenses()->count() }} dép.
                        </span>
                        {{-- Seules les catégories personnalisées (is_custom) peuvent être supprimées --}}
                        @if($cat->is_custom)
                            <form method="POST" action="{{ route('categories.destroy', $cat->id) }}"
                                  onsubmit="return confirm('Supprimer cette catégorie ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="p-1 text-slate-400 hover:text-rose-600 text-lg font-bold
                                               transition-colors">&times;</button>
                            </form>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Modale d'ajout d'une nouvelle catégorie (gérée par Alpine.js) --}}
        <div x-show="createOpen"
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm"
             style="display: none;">
            <div class="bg-white border border-slate-200 rounded-2xl p-6 max-w-md w-full shadow-2xl space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <h3 class="text-base font-bold text-slate-900">Ajouter une Catégorie</h3>
                    <button @click="createOpen = false"
                            class="text-slate-400 hover:text-slate-600 text-xl font-bold">&times;</button>
                </div>
                <form method="POST" action="{{ route('categories.store') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">
                            Nom de la Catégorie *
                        </label>
                        <input type="text" name="name" required placeholder="Ex: Billets d'avion & Hôtels"
                               class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm
                                      text-slate-900 focus:ring-2 focus:ring-sky-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">
                            Poste Budgétaire Parent *
                        </label>
                        <select name="parent_type" required
                                class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm
                                       text-slate-900 focus:ring-2 focus:ring-sky-500 focus:outline-none">
                            @foreach($parent_types as $key => $label)
                                <option value="{{ $key }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">
                            Couleur d'identification
                        </label>
                        <input type="color" name="color" value="#0284c7"
                               class="h-10 w-full p-1 rounded-xl bg-slate-50 border border-slate-300 cursor-pointer">
                    </div>
                    <div class="pt-4 flex justify-end space-x-2">
                        <button type="button" @click="createOpen = false"
                                class="px-4 py-2 bg-slate-100 text-slate-700 text-xs font-semibold rounded-xl
                                       border border-slate-200">Annuler</button>
                        <button type="submit"
                                class="px-5 py-2 bg-[#0284c7] hover:bg-[#0369a1] text-white text-xs font-semibold
                                       rounded-xl shadow-sm">Créer Catégorie</button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</x-app-layout>
