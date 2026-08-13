{{-- 
    Vue du Journal d'Audit et de Sécurité (Activity Log).
    Exclusif à l'Administrateur ('admin').
    Affiche la traçabilité intégrale de toutes les actions sensibles (horodatage, auteur, description, entité ciblée).
--}}
<x-app-layout>
    <x-slot name="header">Journal d'Audit & Sécurité (Audit Log)</x-slot>
    <x-slot name="title">Journal d'Audit</x-slot>

    <div class="space-y-6">

        <!-- Top Header Card (Light Theme) -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-sm">
            <h3 class="text-base font-bold text-slate-900">Traçabilité Intégrale des Actions</h3>
            <p class="text-xs text-slate-500 mt-1">
                Historique des créations, modifications et suppressions effectuées par les utilisateurs.
            </p>
        </div>

        <!-- Table Card (Light Theme) -->
        <div class="bg-white border border-slate-200/80 rounded-2xl shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-100/80 border-b border-slate-200 text-slate-700 uppercase"
                           style="letter-spacing: 0.05em; font-weight: 600;">
                        <tr>
                            <th class="px-6 py-4">Horodatage</th>
                            <th class="px-6 py-4">Utilisateur (Auteur)</th>
                            <th class="px-6 py-4">Description Action</th>
                            <th class="px-6 py-4">Entité Concernée</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-800">
                        @forelse($activities as $act)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="px-6 py-4 font-mono text-slate-500">
                                    {{ $act->created_at?->format('d/m/Y H:i:s') }}
                                </td>
                                <td class="px-6 py-4 font-semibold text-slate-900">
                                    {{ $act->causer->name ?? 'Système' }}
                                    @if($act->causer)
                                        <div class="text-[10px] text-slate-400 font-normal">
                                            {{ $act->causer->email }}
                                        </div>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <span class="px-2.5 py-1 rounded-md text-[11px] font-semibold
                                                 bg-indigo-50 text-indigo-700 border border-indigo-200">
                                        {{ $act->description }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-slate-600 font-mono">
                                    {{ class_basename($act->subject_type ?? '-') }} #{{ $act->subject_id ?? '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-12 text-center text-slate-400">
                                    Aucune activité enregistrée.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($activities->hasPages())
                <div class="px-6 py-4 border-t border-slate-100 bg-slate-50">
                    {{ $activities->links() }}
                </div>
            @endif
        </div>

    </div>
</x-app-layout>
