<x-guest-layout>
    <x-slot name="title">Activation Compte Client</x-slot>

    <div class="mb-6">
        <h2 class="text-xl font-bold text-white">Activation de votre compte Client</h2>
        <p class="text-xs text-slate-400 mt-1">
            Vous avez été invité(e) en tant que représentant de
            <strong class="text-indigo-400 font-semibold">{{ $client->name }}</strong>.
        </p>
    </div>

    <form method="POST" action="{{ $submitUrl }}" class="space-y-4">
        @csrf

        <!-- Nom complet -->
        <div>
            <label for="name" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">
                Nom et Prénom
            </label>
            <input id="name" 
                   type="text" 
                   name="name" 
                   value="{{ old('name') }}" 
                   required 
                   autofocus 
                   placeholder="Ex: Jean Dupont"
                   class="w-full px-4 py-2.5 bg-slate-950/80 border border-slate-800 rounded-xl text-sm
                          text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-500
                          focus:border-indigo-500 transition-all @error('name') border-rose-500 @enderror">
            @error('name')
                <p class="mt-1 text-xs text-rose-400 font-medium">{{ $message }}</p>
            @enderror
        </div>

        <!-- Adresse Email -->
        <div>
            <label for="email" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">
                Adresse Email
            </label>
            <input id="email" 
                   type="email" 
                   name="email" 
                   value="{{ old('email', $defaultEmail) }}" 
                   required 
                   placeholder="ex: contact@entreprise.com"
                   class="w-full px-4 py-2.5 bg-slate-950/80 border border-slate-800 rounded-xl text-sm
                          text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-500
                          focus:border-indigo-500 transition-all @error('email') border-rose-500 @enderror">
            @error('email')
                <p class="mt-1 text-xs text-rose-400 font-medium">{{ $message }}</p>
            @enderror
        </div>

        <!-- Mot de passe -->
        <div>
            <label for="password" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">
                Mot de passe
            </label>
            <input id="password" 
                   type="password" 
                   name="password" 
                   required 
                   placeholder="Minimum 8 caractères"
                   class="w-full px-4 py-2.5 bg-slate-950/80 border border-slate-800 rounded-xl text-sm
                          text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-500
                          focus:border-indigo-500 transition-all @error('password') border-rose-500 @enderror">
            @error('password')
                <p class="mt-1 text-xs text-rose-400 font-medium">{{ $message }}</p>
            @enderror
        </div>

        <!-- Confirmation mot de passe -->
        <div>
            <label for="password_confirmation"
                   class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">
                Confirmer le mot de passe
            </label>
            <input id="password_confirmation" 
                   type="password" 
                   name="password_confirmation" 
                   required 
                   placeholder="Répétez le mot de passe"
                   class="w-full px-4 py-2.5 bg-slate-950/80 border border-slate-800 rounded-xl text-sm
                          text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-500
                          focus:border-indigo-500 transition-all">
        </div>

        <!-- Bouton de validation -->
        <div class="pt-2">
            <button type="submit"
                    class="w-full py-3 px-4 bg-gradient-to-r from-indigo-600 to-indigo-500 hover:from-indigo-500
                           hover:to-indigo-400 text-white font-semibold text-sm rounded-xl shadow-lg
                           focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all flex items-center
                           justify-center space-x-2">
                <span>Créer mon compte et accéder aux projets</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                </svg>
            </button>
        </div>
    </form>
</x-guest-layout>
