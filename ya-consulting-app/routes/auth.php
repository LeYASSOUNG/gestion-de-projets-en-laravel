<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use Illuminate\Support\Facades\Route;

/**
|--------------------------------------------------------------------------
| Routes d'Authentification (Laravel Breeze / Custom)
|--------------------------------------------------------------------------
|
| Ce fichier contient les routes pour la connexion des utilisateurs invités
| et la déconnexion sécurisée des utilisateurs authentifiés.
|
*/


// ─── Espace Invité (Connexion) ─────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('login',  [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store']);
});

// ─── Espace Connecté (Déconnexion) ─────────────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
});

