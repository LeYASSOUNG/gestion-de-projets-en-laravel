<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

/**
|--------------------------------------------------------------------------
| Routes Console et Planificateur de Tâches (Laravel Scheduler)
|--------------------------------------------------------------------------
|
| Ce fichier enregistre les commandes CLI personnalisées et la planification
| automatique des tâches récurrentes de l'application.
|
*/


Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Affiche une citation inspirante');

// ─── Planification Automatique ──────────────────────────────────────────────
// Sauvegarde automatique quotidienne de la base de données à minuit (Cahier des Charges §4.3)
Schedule::command('backup:run')->dailyAt('00:00');

