/**
 * ==============================================================================
 * JAVASCRIPT APP INITIALIZER - YA CONSULTING
 * ==============================================================================
 * Initialise les dépendances JavaScript frontend :
 * - Alpine.js : Framework léger pour la réactivité DOM UI.
 * - ApexCharts : Bibliothèque de graphiques interactifs.
 * - Bootstrap JS : Configuration Axios et sécurité CSRF.
 */

import Alpine from 'alpinejs';
import ApexCharts from 'apexcharts';
import './bootstrap';
import '../css/app.css';

// Attachement d'Alpine.js à l'objet global window et démarrage du framework
window.Alpine = Alpine;
Alpine.start();

// Attachement d'ApexCharts à l'objet global window pour accès direct depuis Blade
window.ApexCharts = ApexCharts;

