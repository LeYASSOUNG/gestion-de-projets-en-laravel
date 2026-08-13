<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

/**
 * Contrôleur de gestion du profil de l'utilisateur connecté.
 *
 * Permet à tout utilisateur authentifié de modifier ses informations personnelles
 * (nom, adresse email) et de mettre à jour son mot de passe en vérifiant le mot de passe actuel.
 */
class ProfileController extends Controller
{
    /**
     * Affiche la vue d'édition du profil utilisateur.
     *
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function edit(Request $request)
    {
        return view('profile.edit', [
            'user' => Auth::user(),
        ]);
    }

    /**
     * Traite la mise à jour des informations de profil et du mot de passe.
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        $validated = $request->validate([
            'name'             => 'required|string|max:255',
            'email'            => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'current_password' => 'nullable|string|required_with:new_password',
            'new_password'     => ['nullable', 'confirmed', Password::defaults()],
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];

        // Si une modification de mot de passe est demandée, vérifier l'ancien mot de passe
        if ($request->filled('new_password')) {
            if (!Hash::check($validated['current_password'], $user->password)) {
                return back()->withErrors([
                    'current_password' => 'Le mot de passe actuel est incorrect.'
                ]);
            }
            $user->password = Hash::make($validated['new_password']);
        }

        $user->save();

        // Enregistrement de la modification dans le journal d'audit
        activity()->causedBy($user)
            ->performedOn($user)
            ->log('Profil mis à jour');

        return redirect()->route('profile.edit')
            ->with('success', 'Profil mis à jour avec succès.');
    }
}

