<x-app-layout>
    <x-slot name="header">Mon Profil Utilisateur</x-slot>
    <x-slot name="title">Mon Profil</x-slot>

    <div class="max-w-4xl mx-auto space-y-6">
        
        <!-- Informations personnelles -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-8 shadow-sm">
            <div class="flex items-center space-x-3 mb-6 pb-4 border-b border-slate-100">
                <div class="w-10 h-10 rounded-xl bg-sky-50 border border-sky-200/60 flex items-center
                            justify-center text-sky-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-base font-bold text-slate-900">Informations Personnelles</h3>
                    <p class="text-xs text-slate-500">
                        Mettez à jour vos coordonnées et l'adresse email de votre compte.
                    </p>
                </div>
            </div>

            <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
                @csrf
                @method('PATCH')

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Nom -->
                    <div>
                        <label for="name"
                               class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                            Nom complet
                        </label>
                        <input id="name" type="text" name="name"
                               value="{{ old('name', $user->name) }}" required
                               class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm
                                      text-slate-900 focus:outline-none focus:ring-2 focus:ring-sky-500
                                      focus:border-sky-500 transition-all
                                      @error('name') border-rose-500 @enderror">
                        @error('name')
                            <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email"
                               class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                            Adresse Email
                        </label>
                        <input id="email" type="email" name="email"
                               value="{{ old('email', $user->email) }}" required
                               class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm
                                      text-slate-900 focus:outline-none focus:ring-2 focus:ring-sky-500
                                      focus:border-sky-500 transition-all
                                      @error('email') border-rose-500 @enderror">
                        @error('email')
                            <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Changement de mot de passe facultatif -->
                <div class="pt-6 mt-6 border-t border-slate-100">
                    <h4 class="text-sm font-bold text-slate-900 mb-4">
                        Changement de mot de passe (optionnel)
                    </h4>
                    
                    <div class="space-y-4">
                        <div>
                            <label for="current_password"
                                   class="block text-xs font-semibold text-slate-700 uppercase tracking-wider
                                          mb-1.5">
                                Mot de passe actuel
                            </label>
                            <input id="current_password" type="password" name="current_password"
                                   placeholder="Saisir votre mot de passe actuel"
                                   class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl
                                          text-sm text-slate-900 focus:outline-none focus:ring-2
                                          focus:ring-sky-500 focus:border-sky-500 transition-all
                                          @error('current_password') border-rose-500 @enderror">
                            @error('current_password')
                                <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="new_password"
                                       class="block text-xs font-semibold text-slate-700 uppercase
                                              tracking-wider mb-1.5">
                                    Nouveau mot de passe
                                </label>
                                <input id="new_password" type="password" name="new_password"
                                       placeholder="Nouveau mot de passe"
                                       class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl
                                              text-sm text-slate-900 focus:outline-none focus:ring-2
                                              focus:ring-sky-500 focus:border-sky-500 transition-all
                                              @error('new_password') border-rose-500 @enderror">
                                @error('new_password')
                                    <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="new_password_confirmation"
                                       class="block text-xs font-semibold text-slate-700 uppercase
                                              tracking-wider mb-1.5">
                                    Confirmer nouveau mot de passe
                                </label>
                                <input id="new_password_confirmation" type="password"
                                       name="new_password_confirmation"
                                       placeholder="Confirmer nouveau mot de passe"
                                       class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl
                                              text-sm text-slate-900 focus:outline-none focus:ring-2
                                              focus:ring-sky-500 focus:border-sky-500 transition-all">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="pt-6 flex justify-end">
                    <button type="submit"
                            class="px-6 py-2.5 bg-[#0284c7] hover:bg-[#0369a1] text-white font-semibold
                                   text-xs rounded-xl shadow-md transition-all">
                        Enregistrer les modifications
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
