<x-app-layout>
    <x-slot name="header">Saisie d'une Nouvelle Dépense</x-slot>
    <x-slot name="title">Nouvelle Dépense</x-slot>

    <div class="max-w-2xl mx-auto space-y-6">
        <form method="POST" action="{{ route('expenses.store') }}" enctype="multipart/form-data"
              class="bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-8 shadow-sm space-y-6">
            @csrf

            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Enregistrer une Sortie Financière</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Renseignez le montant et joignez un justificatif.</p>
                </div>
                <a href="{{ route('expenses.index') }}"
                   class="text-xs text-slate-500 hover:text-slate-900 font-medium">&larr; Annuler</a>
            </div>

            <!-- Projet -->
            <div>
                <label for="project_id"
                       class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                    Projet Concerné *
                </label>
                <select id="project_id" name="project_id" required
                        class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm
                               text-slate-900 focus:ring-2 focus:ring-sky-500
                               @error('project_id') border-rose-500 @enderror">
                    <option value="">Sélectionner un projet...</option>
                    @foreach($projects as $p)
                        <option value="{{ $p->id }}"
                            {{ old('project_id', $selected_project->id ?? '') == $p->id ? 'selected' : '' }}>
                            {{ $p->name }} (Budget: {{ number_format($p->budget, 0, ',', ' ') }} FCFA)
                        </option>
                    @endforeach
                </select>
                @error('project_id')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <!-- Catégorie -->
                <div>
                    <label for="category_id"
                           class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                        Catégorie de Dépense *
                    </label>
                    <select id="category_id" name="category_id" required
                            class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm
                                   text-slate-900 focus:ring-2 focus:ring-sky-500
                                   @error('category_id') border-rose-500 @enderror">
                        <option value="">Sélectionner une catégorie...</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}"
                                {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Date -->
                <div>
                    <label for="date"
                           class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                        Date de la dépense *
                    </label>
                    <input id="date" type="date" name="date"
                           value="{{ old('date', date('Y-m-d')) }}" required
                           class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm
                                  text-slate-900 focus:ring-2 focus:ring-sky-500
                                  @error('date') border-rose-500 @enderror">
                    @error('date')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Montant -->
            <div>
                <label for="amount"
                       class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                    Montant (FCFA) *
                </label>
                <input id="amount" type="number" step="any" min="0" name="amount"
                       value="{{ old('amount') }}" required placeholder="Ex: 150000"
                       class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm
                              text-slate-900 font-bold focus:ring-2 focus:ring-sky-500
                              @error('amount') border-rose-500 @enderror">
                @error('amount')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Description -->
            <div>
                <label for="description"
                       class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                    Description / Motif
                </label>
                <textarea id="description" name="description" rows="3"
                          placeholder="Ex: Achat d'équipements de mesure réseau et câbles"
                          class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm
                                 text-slate-900 focus:ring-2 focus:ring-sky-500">{{ old('description') }}</textarea>
            </div>

            <!-- Pièce Justificative -->
            <div>
                <label for="receipt"
                       class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                    Justificatif (PDF / Image - Max 5Mo)
                </label>
                <input id="receipt" type="file" name="receipt"
                       accept=".pdf,.jpg,.jpeg,.png,.webp"
                       class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl
                              file:border-0 file:text-xs file:font-semibold file:bg-sky-50 file:text-sky-700
                              hover:file:bg-sky-100">
                @error('receipt')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="pt-6 border-t border-slate-100 flex justify-end space-x-3">
                <a href="{{ route('expenses.index') }}"
                   class="px-5 py-2.5 bg-slate-100 text-slate-700 text-xs font-semibold rounded-xl
                          border border-slate-200">
                    Annuler
                </a>
                <button type="submit"
                        class="px-6 py-2.5 bg-[#0284c7] hover:bg-[#0369a1] text-white font-semibold text-xs
                               rounded-xl shadow-md transition-all">
                    Enregistrer la dépense
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
