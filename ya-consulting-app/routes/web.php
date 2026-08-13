<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HistoryStatsController;
use Illuminate\Support\Facades\Route;

// ─── Redirection racine ───────────────────────────────────────────
// L'URL racine "/" redirige automatiquement vers le tableau de bord.
// Si l'utilisateur n'est pas connecté, Laravel le redirige vers /login.
Route::get('/', fn() => redirect()->route('dashboard'));

// Charge les routes d'authentification (login, logout...)
require __DIR__.'/auth.php';

// ─── Routes Publiques Signées ──────────────────────────────────────
// Liens d'invitation sécurisés pour la création d'espace client.
// Le middleware 'signed' valide la signature cryptographique de l'URL.
Route::get('/client-invite/{client}', [\App\Http\Controllers\Auth\ClientRegistrationController::class, 'create'])
    ->name('client.register')
    ->middleware('signed');

Route::post('/client-invite/{client}', [\App\Http\Controllers\Auth\ClientRegistrationController::class, 'store'])
    ->name('client.register.store')
    ->middleware('signed');

// ─── Routes Protégées (Authentifié + Email Vérifié) ───────────────
// Nécessitent un compte actif. Contrôle d'accès fin géré par les Policies et Rôles.
Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard : page d'accueil principale avec KPIs et graphiques ApexCharts
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profil utilisateur : modification du nom, email et mot de passe
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Projets : CRUD complet. L'accès aux actions est filtré par ProjectPolicy.
    Route::resource('projects', ProjectController::class);

    // ─── Espace Interne (Admin, Chef de Projet, Collaborateur) ────
    Route::middleware('role:admin|chef_projet|collaborateur')->group(function () {
        // Dépenses : CRUD et téléchargement de justificatifs
        Route::resource('expenses', ExpenseController::class);
        Route::get('/projects/{project}/expenses/create', [ExpenseController::class, 'createForProject'])
            ->name('expenses.create-for-project');
        Route::get('/expenses/{expense}/receipt', [ExpenseController::class, 'downloadReceipt'])
            ->name('expenses.receipt');

        // Encaissements / Paiements clients
        Route::get('/projects/{project}/payments/create', [PaymentController::class, 'createForProject'])
            ->name('payments.create-for-project');
        Route::post('/payments', [PaymentController::class, 'store'])->name('payments.store');
        Route::delete('/payments/{payment}', [PaymentController::class, 'destroy'])->name('payments.destroy');

        // Fiches clients
        Route::resource('clients', ClientController::class);

        // Historique & Analyses Statistiques
        Route::get('/history-stats', [HistoryStatsController::class, 'index'])->name('history-stats.index');
    });

    // ─── Module de Rapports (Admin + Chef de projet) ─────────────
    // Génération et téléchargement des bilans mensuels PDF (DomPDF) / CSV
    Route::middleware('role:admin|chef_projet')->group(function () {
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::post('/reports/generate', [ReportController::class, 'generate'])->name('reports.generate');
        Route::get('/reports/{report}/download', [ReportController::class, 'download'])->name('reports.download');
    });

    // ─── Espace Administration (Admin uniquement) ────────────────
    // Gestion globale des accès, du paramétrage et de la sécurité
    Route::middleware('role:admin')->group(function () {
        // Gestion des comptes utilisateurs et attribution des rôles
        Route::resource('users', \App\Http\Controllers\UserController::class)
            ->except(['create', 'show']);

        // Référentiel des catégories de dépenses
        Route::resource('categories', \App\Http\Controllers\ExpenseCategoryController::class)
            ->except(['create', 'edit', 'show']);

        // Journal d'audit : historique des activités sensibles
        Route::get('/activity-logs', [\App\Http\Controllers\ActivityLogController::class, 'index'])
            ->name('activity-logs.index');
    });
});


