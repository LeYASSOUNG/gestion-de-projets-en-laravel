<x-app-layout>
    <x-slot name="header">Modification de la Dépense #{{ $expense->id }}</x-slot>
    <x-slot name="title">Modifier Dépense</x-slot>

    <div class="max-w-2xl mx-auto space-y-6">
        <form method="POST" action="{{ route('expenses.update', $expense->id) }}"
              enctype="multipart/form-data"
              class="bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-8 shadow-sm space-y-6">
            @csrf
            @method('PUT')

            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Mettre à Jour la Dépense</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Projet : {{ $expense->project->name ?? '-' }}</p>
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
                               text-slate-900 focus:ring-2 focus:ring-sky-500">
                    @foreach($projects as $p)
                        <option value="{{ $p->id }}"
                            {{ old('project_id', $expense->project_id) == $p->id ? 'selected' : '' }}>
                            {{ $p->name }}
                        </option>
                    @endforeach
                </select>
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
                                   text-slate-900 focus:ring-2 focus:ring-sky-500">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}"
                                {{ old('category_id', $expense->category_id) == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Date -->
                <div>
                    <label for="date"
                           class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                        Date de la dépense *
                    </label>
                    <input id="date" type="date" name="date"
                           value="{{ old('date', $expense->date?->format('Y-m-d')) }}" required
                           class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm
                                  text-slate-900 focus:ring-2 focus:ring-sky-500">
                </div>
            </div>

            <!-- Montant -->
            <div>
                <label for="amount"
                       class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                    Montant (FCFA) *
                </label>
                <input id="amount" type="number" step="any" min="0" name="amount"
                       value="{{ old('amount', $expense->amount) }}" required
                       class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm
                              text-slate-900 font-bold focus:ring-2 focus:ring-sky-500">
            </div>

            <!-- Description -->
            <div>
                <label for="description"
                       class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                    Description / Motif
                </label>
                <textarea id="description" name="description" rows="3"
                          class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm
                                 text-slate-900 focus:ring-2 focus:ring-sky-500"
                >{{ old('description', $expense->description) }}</textarea>
            </div>

            <!-- Justificatif -->
            <div>
                <label for="receipt"
                       class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                    Remplacer le Justificatif (Optionnel)
                </label>
                @if($expense->receipt_path)
                    <p class="text-xs text-sky-600 font-semibold mb-2">
                        Fichier actuel : {{ $expense->receipt_original_name ?? 'Fichier joint' }}
                    </p>
                @endif
                <input id="receipt" type="file" name="receipt"
                       accept=".pdf,.jpg,.jpeg,.png,.webp"
                       class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl
                              file:border-0 file:text-xs file:font-semibold file:bg-sky-50 file:text-sky-700
                              hover:file:bg-sky-100">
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
                    Mettre à jour la dépense
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
