{{-- 
    Vue d'Administration des Utilisateurs & Attribution des Rôles.
    Réservée exclusivement à l'Administrateur ('admin').
    Permet la création, l'édition de compte, la réinitialisation de mot de passe et l'attribution des rôles Spatie.
--}}
<x-app-layout>
    <x-slot name="header">Gestion des Utilisateurs &amp; Accès</x-slot>
    <x-slot name="title">Utilisateurs</x-slot>

    <div class="space-y-6" x-data="{ createModalOpen: false }">

        <!-- Search Bar & Add User (Light Theme) -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4
                    bg-white border border-slate-200/80 rounded-2xl p-4 sm:p-6 shadow-sm">
            <form method="GET" action="{{ route('users.index') }}"
                  class="flex items-center space-x-2 flex-1 max-w-md">
                <input type="text" name="search" value="{{ $filters['search'] ?? '' }}"
                       placeholder="Rechercher un utilisateur par nom ou email..."
                       class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs
                              text-slate-900 placeholder-slate-400 focus:ring-2 focus:ring-sky-500 shadow-xs">
                <button type="submit"
                        class="px-3 py-2 bg-slate-100 hover:bg-slate-200 text-xs text-slate-800 font-semibold
                               rounded-xl border border-slate-200">
                    Rechercher
                </button>
            </form>

            <button @click="createModalOpen = true"
                    class="px-4 py-2.5 bg-[#0284c7] hover:bg-[#0369a1] text-white font-semibold text-xs
                           rounded-xl shadow-md flex items-center justify-center space-x-2 transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 4v16m8-8H4"/>
                </svg>
                <span>Nouvel Utilisateur</span>
            </button>
        </div>

        <!-- Users Table Card (Light Theme) -->
        <div class="bg-white border border-slate-200/80 rounded-2xl shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-100/80 border-b border-slate-200 text-slate-700
                                  uppercase tracking-wider font-semibold">
                        <tr>
                            <th class="px-6 py-4">Nom et Prénom</th>
                            <th class="px-6 py-4">Adresse Email</th>
                            <th class="px-6 py-4">Rôle</th>
                            <th class="px-6 py-4">Compte Client Associé</th>
                            <th class="px-6 py-4 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-800">
                        @forelse($users as $u)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="px-6 py-4 font-bold text-slate-900">{{ $u->name }}</td>
                                <td class="px-6 py-4 text-indigo-600 font-mono">{{ $u->email }}</td>
                                <td class="px-6 py-4">
                                    @php $rName = $u->roles->first()?->name ?? 'aucun'; @endphp
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-semibold
                                                 uppercase border
                                        {{ $rName === 'admin'
                                           ? 'bg-rose-50 text-rose-700 border-rose-200' : '' }}
                                        {{ $rName === 'chef_projet'
                                           ? 'bg-indigo-50 text-indigo-700 border-indigo-200' : '' }}
                                        {{ $rName === 'collaborateur'
                                           ? 'bg-amber-50 text-amber-700 border-amber-200' : '' }}
                                        {{ $rName === 'client'
                                           ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : '' }}">
                                        {{ $rName }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-slate-500">{{ $u->client->name ?? '-' }}</td>
                                <td class="px-6 py-4 text-center">
                                    @if($u->id !== Auth::id())
                                        <form method="POST"
                                              action="{{ route('users.destroy', $u->id) }}"
                                              onsubmit="return confirm('Supprimer cet utilisateur ?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="p-1.5 text-slate-400 hover:text-rose-600
                                                           hover:bg-slate-100 rounded-lg transition-colors">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                     viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                          stroke-width="2"
                                                          d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0
                                                             01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1
                                                             -1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                </svg>
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-slate-400">
                                    Aucun utilisateur trouvé.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($users->hasPages())
                <div class="px-6 py-4 border-t border-slate-100 bg-slate-50">
                    {{ $users->links() }}
                </div>
            @endif
        </div>

        <!-- Modal Création Utilisateur (Light Theme) -->
        <div x-show="createModalOpen"
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm"
             style="display: none;">
            <div class="bg-white border border-slate-200 rounded-2xl p-6 max-w-md w-full shadow-2xl space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <h3 class="text-base font-bold text-slate-900">Créer un Nouvel Utilisateur</h3>
                    <button @click="createModalOpen = false"
                            class="text-slate-400 hover:text-slate-600 text-xl font-bold">&times;</button>
                </div>
                <form method="POST" action="{{ route('users.store') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">
                            Nom Complet *
                        </label>
                        <input type="text" name="name" required placeholder="Jean Dupont"
                               class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm
                                      text-slate-900 focus:ring-2 focus:ring-sky-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">
                            Adresse Email *
                        </label>
                        <input type="email" name="email" required
                               placeholder="jean.dupont@ges-pro.com"
                               class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm
                                      text-slate-900 focus:ring-2 focus:ring-sky-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">
                            Mot de Passe *
                        </label>
                        <input type="password" name="password" required placeholder="••••••••••••"
                               class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm
                                      text-slate-900 focus:ring-2 focus:ring-sky-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">
                            Rôle Système *
                        </label>
                        <select name="role" required
                                class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm
                                       text-slate-900 focus:ring-2 focus:ring-sky-500 focus:outline-none">
                            <option value="admin">Administrateur (Accès Total)</option>
                            <option value="chef_projet">Chef de Projet</option>
                            <option value="collaborateur">Collaborateur (Lecture seule)</option>
                        </select>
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
                            Créer le Compte
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</x-app-layout>
