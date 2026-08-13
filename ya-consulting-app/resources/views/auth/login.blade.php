{{-- 
    ==============================================================================
    PAGE DE CONNEXION (LOGIN) — YA CONSULTING
    ==============================================================================
    Interface de connexion principale :
    - Split Screen réactif (Nuances Bleu Océan / Ciel).
    - Formulaire de saisie d'identifiants (Email et mot de passe).
    - Mémorisation de session ("Se souvenir de moi").
--}}
<x-guest-layout :fullWidth="true" :full-width="true">
    <x-slot name="title">Connexion</x-slot>

    <!-- Full-Screen Split Viewport with Corporate Royal Blue & Slate Theme -->
    <div class="min-h-screen w-full grid grid-cols-1 lg:grid-cols-12 relative overflow-y-auto bg-slate-50">
        
        <!-- Left Column: Rich Royal Corporate Blue Split (50% Split on Desktop, Compact Header on Mobile) -->
        <div class="lg:col-span-6 p-5 sm:p-8 lg:p-14 flex flex-col justify-between relative overflow-hidden
                    border-b lg:border-b-0 lg:border-r border-blue-900/40 min-h-0 lg:min-h-screen shadow-xl
                    lg:shadow-2xl"
             style="background: linear-gradient(135deg, #1e3a8a 0%, #172554 60%, #0f172a 100%);">
            
            <!-- Ambient Glowing Light Orbs -->
            <div class="absolute -top-32 -left-32 w-[550px] h-[550px] pointer-events-none"
                 style="background-color: rgba(255, 255, 255, 0.08); filter: blur(80px);"></div>
            <div class="absolute -bottom-32 -right-32 w-[550px] h-[550px] pointer-events-none"
                 style="background-color: rgba(30, 64, 175, 0.25); filter: blur(80px);"></div>

            <!-- Top Header & High-Visibility Logo -->
            <div class="relative z-10 flex items-center justify-between lg:block">
                <a href="/"
                   class="inline-flex items-center px-4 py-2.5 sm:px-6 sm:py-4 border hover:opacity-95
                          transition-all duration-200"
                   style="background-color: #1e3a8a; border: 1.5px solid rgba(255, 255, 255, 0.4);
                          box-shadow: 0 14px 35px -5px rgba(0,0,0,0.45);">
                    <img src="/images/logo.svg" alt="YA CONSULTING GEST-PRO" class="h-10 sm:h-14 lg:h-16 w-auto">
                </a>
                <span class="lg:hidden text-[10px] font-extrabold text-white uppercase tracking-widest px-3 py-1
                             bg-blue-900/80 border border-blue-700">
                    GEST-PRO
                </span>
            </div>

            <!-- Central Content: Headline & 4 Feature Badges (Full on Desktop, Compact on Mobile) -->
            <div class="relative z-10 my-auto py-4 lg:py-8 space-y-4 lg:space-y-8 max-w-xl">
                <!-- Tag & Headline -->
                <div class="space-y-2 lg:space-y-4">
                    <span class="hidden sm:inline-block text-xs font-extrabold text-white uppercase tracking-widest
                                 px-4 py-1.5 shadow-md"
                          style="background-color: rgba(23, 37, 84, 0.8); border: 1px solid rgba(255, 255, 255, 0.3);">
                        Plateforme de Gestion &amp; Rentabilité
                    </span>
                    <h1 class="text-xl sm:text-3xl lg:text-5xl font-extrabold text-white leading-tight
                               tracking-tight drop-shadow-md">
                        Pilotez vos projets avec une
                        <span style="color: #fde047; text-decoration: underline;
                                     text-decoration-color: rgba(253, 224, 71, 0.6); text-underline-offset: 6px;">
                            précision absolue
                        </span>.
                    </h1>
                    <p class="hidden sm:block text-xs sm:text-base leading-relaxed font-semibold text-blue-100">
                        Maîtrisez vos coûts, optimisez votre marge brute et suivez la rentabilité globale
                        de YA CONSULTING en temps réel.
                    </p>
                </div>

                <!-- 4 Key Feature Items (Desktop only for quick mobile login) -->
                <div class="hidden lg:grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Item 1 -->
                    <div class="flex items-start space-x-3.5 p-4 transition-all group shadow-md"
                         style="background-color: rgba(15, 23, 42, 0.45); border: 1px solid rgba(255, 255, 255, 0.15);">
                        <div class="w-10 h-10 flex items-center justify-center flex-shrink-0 font-extrabold
                                    shadow-md text-white"
                             style="background-color: #1e40af;">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                      d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0
                                         0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0
                                         0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                            </svg>
                        </div>
                        <div>
                            <h4 class="text-xs font-bold text-white">Rentabilité Instantanée</h4>
                            <p class="text-[11px] mt-0.5 text-blue-200">Gain brut &amp; Taux calculés</p>
                        </div>
                    </div>

                    <!-- Item 2 -->
                    <div class="flex items-start space-x-3.5 p-4 transition-all group shadow-md"
                         style="background-color: rgba(15, 23, 42, 0.45); border: 1px solid rgba(255, 255, 255, 0.15);">
                        <div class="w-10 h-10 flex items-center justify-center flex-shrink-0 font-extrabold
                                    shadow-md text-white"
                             style="background-color: #1e40af;">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                      d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11
                                         0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1
                                         M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <h4 class="text-xs font-bold text-white">Gestion des Dépenses</h4>
                            <p class="text-[11px] mt-0.5 text-blue-200">Catégorisation &amp; justificatifs</p>
                        </div>
                    </div>

                    <!-- Item 3 -->
                    <div class="flex items-start space-x-3.5 p-4 transition-all group shadow-md"
                         style="background-color: rgba(15, 23, 42, 0.45); border: 1px solid rgba(255, 255, 255, 0.15);">
                        <div class="w-10 h-10 flex items-center justify-center flex-shrink-0 font-extrabold
                                    shadow-md text-white"
                             style="background-color: #1e40af;">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                      d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0
                                         01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                        <div>
                            <h4 class="text-xs font-bold text-white">Rapports Automatisés</h4>
                            <p class="text-[11px] mt-0.5 text-blue-200">Exports PDF &amp; CSV mensuels</p>
                        </div>
                    </div>

                    <!-- Item 4 -->
                    <div class="flex items-start space-x-3.5 p-4 transition-all group shadow-md"
                         style="background-color: rgba(15, 23, 42, 0.45); border: 1px solid rgba(255, 255, 255, 0.15);">
                        <div class="w-10 h-10 flex items-center justify-center flex-shrink-0 font-extrabold
                                    shadow-md text-white"
                             style="background-color: #1e40af;">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                      d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0
                                         01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622
                                         5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                        </div>
                        <div>
                            <h4 class="text-xs font-bold text-white">Sécurité &amp; Traçabilité</h4>
                            <p class="text-[11px] mt-0.5 text-blue-200">Chiffrement &amp; Journal d'Audit</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer Text -->
            <div class="hidden lg:flex relative z-10 items-center justify-between text-xs pt-4 text-blue-200
                        border-t border-blue-800/60">
                <span>&copy; {{ date('Y') }} YA CONSULTING. Tous droits réservés.</span>
                <span class="text-white font-extrabold px-3 py-1 bg-blue-900 border border-blue-700">
                    GEST-PRO v1.0
                </span>
            </div>
        </div>

        <!-- Right Column: Form Container (50% Split on Desktop, Centered Content on Mobile) -->
        <div class="lg:col-span-6 p-4 sm:p-8 lg:p-14 flex items-center justify-center min-h-0 lg:min-h-screen
                    py-8 lg:py-14 relative z-10 bg-slate-50">
            
            <!-- Form Card -->
            <div class="bg-white p-6 sm:p-10 lg:p-12 shadow-xl border border-slate-200/80 max-w-xl w-full
                        space-y-6 sm:space-y-7">
                <div>
                    <h2 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">
                        Espace de connexion
                    </h2>
                    <p class="text-xs sm:text-sm font-medium text-slate-500 mt-1.5">
                        Saisissez vos identifiants pour accéder au tableau de bord.
                    </p>
                </div>

                <!-- Session Flash Message -->
                @if (session('status'))
                    <div class="text-xs font-semibold text-emerald-800 bg-emerald-50 border border-emerald-200
                                p-3.5 flex items-center space-x-2.5">
                        <svg class="w-5 h-5 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span>{{ session('status') }}</span>
                    </div>
                @endif

                <!-- Login Form -->
                <form method="POST" action="{{ route('login') }}" class="space-y-6 sm:space-y-7">
                    @csrf

                    <!-- Email Field -->
                    <div>
                        <label for="email"
                               class="block text-xs sm:text-sm font-extrabold text-slate-800
                                      uppercase tracking-wider mb-2">
                            Adresse email *
                        </label>
                        <div class="relative flex items-center w-full">
                            <div class="absolute left-4 top-1/2 -translate-y-1/2 text-sky-600 z-10 pointer-events-none">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0
                                             00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <input id="email"
                                   type="email"
                                   name="email"
                                   value="{{ old('email') }}"
                                   required
                                   autofocus
                                   placeholder="nom@ya-consulting.com"
                                   class="w-full text-xs sm:text-sm text-slate-900 font-bold placeholder-slate-400
                                          focus:outline-none focus:ring-2 focus:ring-sky-500 bg-white border
                                          border-slate-300 pl-12 pr-4 py-3.5 shadow-xs
                                          @error('email') border-rose-500 @enderror">
                        </div>
                        @error('email')
                            <p class="mt-1.5 text-xs text-rose-600 font-semibold flex items-center space-x-1">
                                <span>⚠️</span><span>{{ $message }}</span>
                            </p>
                        @enderror
                    </div>

                    <!-- Password Field with Toggle Eye -->
                    <div x-data="{ show: false }">
                        <div class="flex items-center justify-between mb-2">
                            <label for="password"
                                   class="block text-xs sm:text-sm font-extrabold text-slate-800
                                          uppercase tracking-wider">
                                Mot de passe *
                            </label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}"
                                   class="text-xs sm:text-sm font-bold text-sky-600 hover:text-sky-800
                                          transition-colors hover:underline">
                                    Oublié ?
                                </a>
                            @endif
                        </div>
                        <div class="relative flex items-center w-full">
                            <div class="absolute left-4 top-1/2 -translate-y-1/2 text-sky-600 z-10 pointer-events-none">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6
                                             a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                </svg>
                            </div>
                            <input id="password"
                                   :type="show ? 'text' : 'password'"
                                   name="password"
                                   required
                                   placeholder="••••••••••••"
                                   class="w-full text-xs sm:text-sm text-slate-900 font-bold placeholder-slate-400
                                          focus:outline-none focus:ring-2 focus:ring-sky-500 bg-white border
                                          border-slate-300 pl-12 pr-12 py-3.5 shadow-xs
                                          @error('password') border-rose-500 @enderror">
                            <button type="button" @click="show = !show"
                                    class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400
                                           hover:text-sky-600 focus:outline-none transition-colors z-10">
                                <svg x-show="!show" class="w-5 h-5" fill="none" stroke="currentColor"
                                     viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542
                                             7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                <svg x-show="show" class="w-5 h-5" fill="none" stroke="currentColor"
                                     viewBox="0 0 24 24"
                                     style="display: none;">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7
                                             a9.97 9.97 0 011.563-3.029m5.858-5.908a10.025 10.025 0 014.122-.975
                                             c4.478 0 8.268 2.943 9.542 7a10.025 10.025 0 01-4.122 5.922
                                             m-1.74-1.74a3 3 0 11-4.243-4.243m4.242 4.242L3 3l18 18"/>
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <p class="mt-1.5 text-xs text-rose-600 font-semibold flex items-center space-x-1">
                                <span>⚠️</span><span>{{ $message }}</span>
                            </p>
                        @enderror
                    </div>

                    <!-- Remember Me -->
                    <div class="flex items-center justify-between pt-0.5">
                        <label class="flex items-center space-x-3 cursor-pointer group">
                            <input type="checkbox" id="remember" name="remember"
                                   class="w-4.5 h-4.5 text-sky-600 focus:ring-sky-500 transition-colors
                                          cursor-pointer border-slate-300">
                            <span class="text-xs sm:text-sm font-semibold text-slate-700 group-hover:text-sky-700
                                         transition-colors">Se souvenir de moi</span>
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <div class="pt-2 pb-1">
                        <button type="submit"
                                class="w-full py-4 px-8 text-white font-extrabold text-xs sm:text-sm shadow-md
                                       hover:bg-[#1e40af] transition-all flex items-center justify-center
                                       space-x-3 group"
                                style="background-color: #1e3a8a;">
                            <span>Se connecter à mon espace</span>
                            <svg class="w-5 h-5 flex-shrink-0 group-hover:translate-x-1 transition-transform
                                        text-amber-400"
                                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                      d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-guest-layout>
