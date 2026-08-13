# YA CONSULTING Project Manager — Application Web

Cette application web est la solution interne de gestion opérationnelle et financière de **YA CONSULTING**. Elle permet d'enregistrer et suivre les projets, d'inviter et associer des clients, de suivre les paiements clients, de saisir les dépenses par catégorie (avec archivage des pièces justificatives) et de générer des rapports de rentabilité et d'audit.

---

## 🛠️ Stack Technique

* **Backend** : Laravel 11.x (PHP 8.2+)
* **Frontend** : Blade Templates + Alpine.js + Tailwind CSS 3.4
* **Visualisation & Graphiques** : ApexCharts (`vue3-apexcharts` / JS)
* **Base de Données** : SQLite (par défaut pour le dev local) / Compatible MySQL & PostgreSQL
* **Génération de PDF** : Barryvdh/laravel-dompdf
* **Rôles & Permissions** : Spatie Laravel-Permission
* **Journal d'Audit** : Spatie Laravel-Activitylog
* **Serveur de dev unifié** : Concurrently via `composer run dev` (Laravel serve, Queue listener, Pail, Vite)

---

## ✨ Fonctionnalités Majeures

1. **Gestion des Rôles & Autorisations (Spatie)** :
   * `admin` (accès total : gestion des utilisateurs, catégories, journal d'audit, projets, dépenses, paiements)
   * `chef_projet` (création et gestion de ses projets, dépenses, paiements clients et rapports)
   * `collaborateur` (consultation générale en lecture seule)
   * `client` (consultation en lecture seule de ses propres projets uniquement)

2. **Suivi des Projets & Alerte Budgétaire** :
   * Budget initial, statut (*en cours*, *en pause*, *terminé*), dates de début/fin, chef de projet responsable et client.
   * 🚨 **Système d'alerte proactive** : Notification et mise en évidence visuelle (icône de cloche) dès qu'un projet atteint ou dépasse **80% de son budget alloué**.

3. **Gestion Financière (Dépenses & Justificatifs)** :
   * Saisie catégorisée des dépenses (Main d'œuvre, Matériel, Transport, Frais administratifs, Communication, etc.).
   * Calcul automatique du Gain Brut et du Taux de Rentabilité (%).
   * Téléversement et consultation des pièces justificatives (reçus PDF, images).

4. **Suivi des Paiements Clients** :
   * Enregistrement des paiements reçus par projet.
   * Comparaison en temps réel des encaissements par rapport au budget total et aux dépenses engagées.

5. **Invitation & Espace Client** :
   * Envoi de liens d'inscription personnalisés et sécurisés (URL signées) pour les clients.
   * Interface sur mesure permettant aux clients de suivre l'avancement de leurs projets en toute transparence.

6. **Rapports Financiers & Statistiques** :
   * **Tableau de bord dynamique** avec ApexCharts :
     * Graphique comparatif : Budget alloué vs Dépenses réelles.
     * Répartition des dépenses par catégorie (Donut).
     * Évolution mensuelle des coûts.
   * **Générateur de rapports** : Exportation de bilans mensuels au format **PDF** et **CSV** avec comparatif d'exercice (N vs N-1).

7. **Journal d'Audit (Activity Log)** :
   * Historisation automatique et traçabilité de toutes les actions sensibles (créations, éditions, suppressions) effectuées par les utilisateurs.

---

## 🚀 Guide d'Installation & Configuration

### 1. Prérequis
Vérifiez la présence des éléments suivants sur votre environnement :
* **PHP** ≥ 8.2 (extensions SQLite, GD, XML, Mbstring activées)
* **Composer** (gestionnaire de paquets PHP)
* **Node.js** ≥ 18 & **npm**

### 2. Cloner et configurer le projet
```bash
# Entrer dans le répertoire de l'application
cd ya-consulting-app

# Installer les dépendances PHP
composer install

# Installer les dépendances JavaScript
npm install

# Copier le fichier d'environnement
# Windows (CMD) : copy .env.example .env
cp .env.example .env

# Générer la clé d'application Laravel
php artisan key:generate
```

### 3. Configurer la base de données
L'application utilise par défaut une base de données locale SQLite.
```bash
# Créer le fichier SQLite vide (PowerShell / Linux)
touch database/database.sqlite
# Ou sous Windows PowerShell : New-Item database/database.sqlite -Force

# Exécuter les migrations et charger les données initiales (rôles, admin, catégories)
php artisan migrate --seed
```

### 4. Configurer le stockage local
Pour permettre le téléchargement et l'affichage des pièces jointes et rapports PDF :
```bash
php artisan storage:link
```

### 5. Démarrer le serveur de développement
L'application dispose d'une commande `composer` personnalisée qui orchestre automatiquement l'ensemble des processus nécessaires en parallèle :
```bash
composer run dev
```
Cette commande démarre simultanément :
* `php artisan serve` (Serveur web Laravel sur http://localhost:8000)
* `php artisan queue:listen` (Traitement des tâches en arrière-plan)
* `php artisan pail` (Suivi en direct des logs)
* `npm run dev` (Serveur de développement Vite pour les assets CSS/JS)

---

## 🔑 Identifiants de Connexion par Défaut

Au lancement des seeders (`php artisan db:seed`), le compte administrateur suivant est créé :

* **Email** : `ya-consulting@ges-pro.com`
* **Mot de passe** : `Admin@2024`

### Gestion des utilisateurs & rôles :
Connecté en tant qu'**Administrateur**, vous pouvez :
1. Créer de nouveaux utilisateurs et leur assigner les rôles `admin`, `chef_projet` ou `collaborateur`.
2. Générer des liens d'invitation sécurisés pour rattacher des utilisateurs aux profils `client`.

---

## 📂 Structure de l'Application

```text
ya-consulting-app/
├── app/
│   ├── Http/Controllers/     # Contrôleurs (Projets, Dépenses, Paiements, Clients, Rapports, Audit)
│   ├── Models/                 # Modèles Eloquent (Project, Expense, Payment, Client, User, etc.)
│   ├── Policies/               # Autorisations et contrôles d'accès par rôle
│   └── Mail/                   # Classes de mail (Invitations clients, notifications)
├── database/
│   ├── migrations/             # Schémas de base de données
│   └── seeders/                # Rôles, permissions, catégories et compte admin initial
├── resources/
│   ├── views/                  # Vues Blade (Dashboard, Projets, Dépenses, Rapports...)
│   └── css/                    # Styles CSS personnalisés et Tailwind CSS
├── routes/
│   ├── web.php                 # Routes de l'application et règles d'accès
│   └── auth.php                # Routes d'authentification Breeze
└── tests/                      # Tests d'intégration et unitaires PHPUnit
```

---

## 🧪 Tests Unitaires & Fonctionnels

Pour s'assurer du bon fonctionnement des composants métier et des règles de sécurité :
```bash
php artisan test
```

---
*Application développée pour **YA CONSULTING**.*
