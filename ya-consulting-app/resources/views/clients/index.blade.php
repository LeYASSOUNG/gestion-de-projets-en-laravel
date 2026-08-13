<x-app-layout>
    <x-slot name="header">Gestion des Clients</x-slot>
    <x-slot name="title">Clients</x-slot>

    <div class="space-y-6" x-data="{ createModalOpen: false, editModalOpen: false, editingClient: {} }">

        <!-- Search & Action Bar (Light Theme) -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4
                    bg-white border border-slate-200/80 rounded-2xl p-4 sm:p-6 shadow-sm">
            <form method="GET" action="{{ route('clients.index') }}"
                  class="flex items-center space-x-2 flex-1 max-w-md">
                <input type="text" name="search" value="{{ $filters['search'] ?? '' }}"
                       placeholder="Rechercher un client..."
                       class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs
                              text-slate-900 placeholder-slate-400 focus:ring-2 focus:ring-sky-500 shadow-xs">
                <button type="submit"
                        class="px-3 py-2 bg-slate-100 hover:bg-slate-200 text-xs text-slate-800 font-semibold
                               rounded-xl border border-slate-200">
                    Rechercher
                </button>
            </form>

            @role('admin|chef_projet')
                <button @click="createModalOpen = true"
                        class="px-4 py-2.5 bg-[#0284c7] hover:bg-[#0369a1] text-white font-semibold text-xs
                               rounded-xl shadow-md flex items-center justify-center space-x-2 transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    <span>Nouveau Client</span>
                </button>
            @endrole
        </div>

        <!-- Clients Table Card (Light Theme) -->
        <div class="bg-white border border-slate-200/80 rounded-2xl shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-100/80 border-b border-slate-200 text-slate-700
                                  uppercase tracking-wider font-semibold">
                        <tr>
                            <th class="px-6 py-4">Raison Sociale / Client</th>
                            <th class="px-6 py-4">Société</th>
                            <th class="px-6 py-4">Email de Contact</th>
                            <th class="px-6 py-4">Téléphone</th>
                            <th class="px-6 py-4 text-center">Projets Associés</th>
                            <th class="px-6 py-4 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-800">
                        @forelse($clients as $c)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="px-6 py-4 font-bold text-slate-900">{{ $c->name }}</td>
                                <td class="px-6 py-4 text-slate-500">{{ $c->company ?? '-' }}</td>
                                <td class="px-6 py-4 text-indigo-600 font-medium">{{ $c->contact_email ?? '-' }}</td>
                                <td class="px-6 py-4 text-slate-500">{{ $c->contact_phone ?? '-' }}</td>
                                <td class="px-6 py-4 text-center font-bold text-slate-900">
                                    {{ $c->projects_count ?? $c->projects()->count() }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    @role('admin|chef_projet')
                                        <div class="flex items-center justify-center space-x-2">
                                            <button @click="editingClient = {{ json_encode($c) }};
                                                            editModalOpen = true"
                                                    class="p-1.5 text-slate-500 hover:text-amber-600
                                                           hover:bg-slate-100 rounded-lg transition-colors">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                     viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                          stroke-width="2"
                                                          d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2
                                                             v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9
                                                             v-2.828l8.586-8.586z"/>
                                                </svg>
                                            </button>
                                            <form method="POST"
                                                  action="{{ route('clients.destroy', $c->id) }}"
                                                  onsubmit="return confirm('Supprimer ce client ?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="p-1.5 text-slate-500 hover:text-rose-600
                                                               hover:bg-slate-100 rounded-lg transition-colors">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                         viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                              stroke-width="2"
                                                              d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0
                                                                 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0
                                                                 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    @endrole
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-slate-400">
                                    Aucun client enregistré.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($clients->hasPages())
                <div class="px-6 py-4 border-t border-slate-100 bg-slate-50">
                    {{ $clients->links() }}
                </div>
            @endif
        </div>

        <!-- Modal Création (Light Theme) -->
        <div x-show="createModalOpen"
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm"
             style="display: none;">
            <div class="bg-white border border-slate-200 rounded-2xl p-6 max-w-md w-full shadow-2xl space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <h3 class="text-base font-bold text-slate-900">Créer un Nouveau Client</h3>
                    <button @click="createModalOpen = false"
                            class="text-slate-400 hover:text-slate-600 text-xl font-bold">&times;</button>
                </div>
                <form method="POST" action="{{ route('clients.store') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">
                            Nom / Raison Sociale *
                        </label>
                        <input type="text" name="name" required
                               class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm
                                      text-slate-900 focus:ring-2 focus:ring-sky-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">
                            Société / Organisation
                        </label>
                        <input type="text" name="company"
                               class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm
                                      text-slate-900 focus:ring-2 focus:ring-sky-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">
                            Email de Contact
                        </label>
                        <input type="email" name="contact_email"
                               class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm
                                      text-slate-900 focus:ring-2 focus:ring-sky-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">
                            Téléphone
                        </label>
                        <input type="text" name="contact_phone"
                               class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm
                                      text-slate-900 focus:ring-2 focus:ring-sky-500 focus:outline-none">
                    </div>
                    <div class="pt-4 flex justify-end space-x-2">
                        <button type="button" @click="createModalOpen = false"
                                class="px-4 py-2 bg-slate-100 text-slate-700 text-xs font-semibold rounded-xl
                                       border border-slate-200">
                            Annuler
                        </button>
                        <button type="submit"
                                class="px-5 py-2 bg-[#0284c7] hover:bg-[#0369a1] text-white text-xs
                                       font-semibold rounded-xl shadow-sm">
                            Enregistrer Client
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</x-app-layout>
