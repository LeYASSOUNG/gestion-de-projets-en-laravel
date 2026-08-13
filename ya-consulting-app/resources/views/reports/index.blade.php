{{-- 
    Vue du Module de Rapports Financiers Mensuels.
    Réservée aux Administrateurs et Chefs de Projet.
    Permet la génération et le téléchargement des bilans financiers mensuels au format PDF (DomPDF) et CSV.
--}}
<x-app-layout>
    <x-slot name="header">Rapports Financiers Mensuels</x-slot>
    <x-slot name="title">Rapports Mensuels</x-slot>

    <div class="space-y-6">

        <!-- Generator Card (Light Theme) -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-sm space-y-4">
            <div class="border-b border-slate-100 pb-3">
                <h3 class="text-base font-bold text-slate-900">Générer un Nouveau Rapport Mensuel</h3>
                <p class="text-xs text-slate-500">
                    Analyse comparative complète (N vs N-1) incluant les projets clôturés et les sorties de caisse.
                </p>
            </div>

            <form method="POST" action="{{ route('reports.generate') }}"
                  class="grid grid-cols-1 sm:grid-cols-4 gap-4 items-end">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                        Mois *
                    </label>
                    <select name="month" required
                            class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs
                                   text-slate-900 focus:ring-2 focus:ring-sky-500 shadow-xs">
                        @foreach($months as $num => $name)
                            <option value="{{ $num }}" {{ date('n') == $num ? 'selected' : '' }}>{{ $name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                        Année *
                    </label>
                    <select name="year" required
                            class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs
                                   text-slate-900 focus:ring-2 focus:ring-sky-500 shadow-xs">
                        @foreach($years as $y)
                            <option value="{{ $y }}" {{ date('Y') == $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                        Format d'export *
                    </label>
                    <select name="file_type" required
                            class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs
                                   text-slate-900 focus:ring-2 focus:ring-sky-500 shadow-xs">
                        <option value="pdf">Document PDF (Imprimable)</option>
                        <option value="excel">Tableur CSV (Excel)</option>
                    </select>
                </div>

                <div>
                    <button type="submit"
                            class="w-full py-2.5 px-4 bg-[#0284c7] hover:bg-[#0369a1] text-white font-semibold
                                   text-xs rounded-xl shadow-md flex items-center justify-center space-x-2
                                   transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1
                                     0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <span>Générer le Rapport</span>
                    </button>
                </div>
            </form>
        </div>

        <!-- History Table (Light Theme) -->
        <div class="bg-white border border-slate-200/80 rounded-2xl shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100">
                <h3 class="text-base font-bold text-slate-900">Historique des Rapports Générés</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-100/80 border-b border-slate-200 text-slate-700 uppercase
                                  tracking-wider font-semibold">
                        <tr>
                            <th class="px-6 py-4">Période</th>
                            <th class="px-6 py-4">Nom du Fichier</th>
                            <th class="px-6 py-4 text-right">Dépenses Mois</th>
                            <th class="px-6 py-4 text-right">Gain Net Mois</th>
                            <th class="px-6 py-4 text-center">Format</th>
                            <th class="px-6 py-4 text-center">Généré par</th>
                            <th class="px-6 py-4 text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-800">
                        @forelse($reports as $r)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="px-6 py-4 font-bold text-slate-900">
                                    {{ $months[$r->month] ?? $r->month }} {{ $r->year }}
                                </td>
                                <td class="px-6 py-4 font-mono text-slate-600">{{ $r->name }}</td>
                                <td class="px-6 py-4 text-right font-bold text-rose-600">
                                    {{ number_format($r->total_expenses, 0, ',', ' ') }} FCFA
                                </td>
                                <td class="px-6 py-4 text-right font-bold
                                           {{ $r->net_profit >= 0 ? 'text-emerald-600' : 'text-rose-600' }}">
                                    {{ number_format($r->net_profit, 0, ',', ' ') }} FCFA
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase
                                                 {{ $r->file_type === 'pdf'
                                                    ? 'bg-rose-50 text-rose-700 border border-rose-200'
                                                    : 'bg-emerald-50 text-emerald-700 border border-emerald-200' }}">
                                        {{ $r->file_type }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center text-slate-500">{{ $r->generator->name ?? 'Système' }}</td>
                                <td class="px-6 py-4 text-center">
                                    <a href="{{ route('reports.download', $r->id) }}"
                                       class="px-3 py-1.5 bg-indigo-50 hover:bg-indigo-100 text-indigo-700
                                              border border-indigo-200 rounded-lg font-semibold text-[11px]
                                              inline-flex items-center space-x-1 transition-colors">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                        </svg>
                                        <span>Télécharger</span>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center text-slate-400">
                                    Aucun rapport mensuel archivé.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($reports->hasPages())
                <div class="px-6 py-4 border-t border-slate-100 bg-slate-50">
                    {{ $reports->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
