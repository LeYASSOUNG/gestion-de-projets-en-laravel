# 🏢 YA CONSULTING — Logiciel de Gestion de Projet

[![Laravel](https://img.shields.io/badge/Laravel-11.x-FF2D20?style=flat-square&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-%3E%3D_8.2-777BB4?style=flat-square&logo=php&logoColor=white)](https://php.net)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-3.x-38B2AC?style=flat-square&logo=tailwind-css&logoColor=white)](https://tailwindcss.com)
[![Alpine.js](https://img.shields.io/badge/Alpine.js-3.x-8BC0D0?style=flat-square&logo=alpine.js&logoColor=white)](https://alpinejs.dev)
[![SQLite](https://img.shields.io/badge/SQLite-3-003B57?style=flat-square&logo=sqlite&logoColor=white)](https://sqlite.org)

> **Solution globale de suivi de projet, de gestion des dépenses, de suivi des paiements clients et d'analyse financière de rentabilité pour YA CONSULTING.**

Ce dépôt contient le code source et la documentation de l'application web de gestion de projets développée sur mesure pour **YA CONSULTING**.

---

## 🌟 Fonctionnalités Clés

* 📊 **Tableau de Bord & KPIs** : Visualisation en temps réel des indicateurs financiers (Budget global, Dépenses totales, Encaissements clients, Gain brut et Taux de rentabilité) avec graphiques interactifs ApexCharts.
* 🚨 **Alerte Budgétaire Proactive** : Détection et notification visuelle immédiate dès qu'un projet atteint ou dépasse **80% de son budget alloué**.
* 🗂️ **Gestion des Projets** : Suivi complet du cycle de vie des projets (statut, budget alloué, dates clés, chef de projet responsable et client attribué).
* 💰 **Gestion des Dépenses & Pièces Justificatives** : Saisie catégorisée des coûts avec archivage et téléchargement sécurisé des reçus et justificatifs (PDF/Images).
* 💳 **Suivi des Paiements Clients** : Enregistrement des paiements reçus par projet avec comparaison dynamique entre encaissements, budget total et dépenses réelles.
* ✉️ **Invitations & Espace Client** : Envoi de liens d'invitation sécurisés (URL signées) permettant aux clients de créer leur compte et de consulter l'avancement de leurs projets en lecture seule.
* 📄 **Rapports Financiers & Exports** : Génération automatisée de rapports mensuels de rentabilité téléchargeables aux formats PDF (via DomPDF) et CSV, incluant des analyses comparatives (N vs N-1).
* 🔑 **Gestion des Accès & Rôles (Spatie)** : Contrôle d'accès fin basé sur les rôles (`admin`, `chef_projet`, `collaborateur`, `client`).
* 📋 **Journal d'Audit & Traçabilité (Activitylog)** : Historisation de l'ensemble des actions sensibles (créations, modifications, suppressions).

---

## 📂 Structure du Dépôt

```text
Logiciel-de-gestion-de-projet-YA-CONSULTING/
├── ya-consulting-app/                      # Application Web principale (Laravel 11, Blade, Alpine.js)
│   ├── app/                                # Logique métier (Modèles, Contrôleurs, Policies)
│   ├── database/                           # Migrations, Factories & Seeders
│   ├── resources/                          # Vues Blade, composants UI et styles Tailwind CSS
│   ├── routes/                             # Déclarations des routes web et auth
│   └── tests/                              # Tests unitaires et fonctionnels (PHPUnit)
├── Cahier De Charges gestion projets Ya Consulting.pdf  # Cahier des charges et spécifications d'origine
└── README.md                               # Guide d'accueil principal (ce fichier)
```

### 🔗 Liens Rapides
* 📄 **Spécifications d'origine** : [Cahier De Charges (PDF)](Cahier%20De%20Charges%20gestion%20projets%20Ya%20Consulting.pdf)
* 📂 **Code Source principal** : Dossier [ya-consulting-app/](ya-consulting-app/)

---

## 👥 Matrice des Rôles & Autorisations

| Rôle | Description | Droits & Privilèges |
| :--- | :--- | :--- |
| **Administrateur (`admin`)** | Accès total à la plateforme. | Gestion des utilisateurs, des catégories de dépenses, du journal d'audit, édition de tous les projets, dépenses et paiements. |
| **Chef de Projet (`chef_projet`)** | Responsable opérationnel. | Création et modification de ses propres projets, enregistrement des dépenses et paiements, génération et téléchargement de rapports. |
| **Collaborateur (`collaborateur`)** | Rôle consultatif interne. | Consultation générale en lecture seule des projets, des dépenses, des clients et du tableau de bord. Aucune action d'écriture. |
| **Client (`client`)** | Partenaire externe. | Consultation en lecture seule exclusive de ses propres projets via un accès dédié. Aucune action d'écriture. |

---

## ⚡ Lancement Rapide (Mode Développement)

### 📋 Prérequis
* **PHP** ≥ 8.2 (extensions SQLite, GD, XML, Mbstring activées)
* **Composer** (gestionnaire de paquets PHP)
* **Node.js** ≥ 18 & **npm**

### 🛠️ Étapes d'installation

1. **Accéder au dossier de l'application :**
   ```bash
   cd ya-consulting-app
   ```

2. **Installer les dépendances PHP et JavaScript :**
   ```bash
   composer install
   npm install
   ```

3. **Configurer l'environnement :**
   * **Linux / macOS / PowerShell :**
     ```bash
     cp .env.example .env
     php artisan key:generate
     ```
   * **Windows (CMD) :**
     ```cmd
     copy .env.example .env
     php artisan key:generate
     ```

4. **Initialiser la base de données (SQLite par défaut) :**
   * **PowerShell :**
     ```powershell
     New-Item database/database.sqlite -Force
     php artisan migrate --seed
     ```
   * **Linux / macOS :**
     ```bash
     touch database/database.sqlite
     php artisan migrate --seed
     ```

5. **Créer le lien symbolique de stockage (justificatifs & PDF) :**
   ```bash
   php artisan storage:link
   ```

6. **Démarrer les services de développement :**
   Une commande unifiée lance le serveur Laravel, le runner de queues, les logs et Vite :
   ```bash
   composer run dev
   ```

7. **Accéder à l'application :**
   Ouvrez votre navigateur sur [**http://localhost:8000**](http://localhost:8000)

---

## 🔑 Compte Administrateur par Défaut

Lors de l'exécution de `php artisan db:seed`, un compte administrateur est automatiquement initialisé :

* **Email** : `ya-consulting@ges-pro.com`
* **Mot de passe** : `Admin@2024`

> [!TIP]
> Depuis l'espace d'administration, vous pouvez inviter de nouveaux utilisateurs ou générer des liens d'inscription personnalisés pour les clients.

---

## 🧪 Tests de Qualité & Stabilité

Pour exécuter l'ensemble des tests unitaires et d'intégration :
```bash
php artisan test
```

---

## 💼 Contexte du Projet & Stage

Ce logiciel a été conçu et réalisé dans le cadre du projet de gestion opérationnelle et financière au sein du cabinet **YA CONSULTING** (Côte d'Ivoire).

**YA CONSULTING** est un cabinet spécialisé dans :
* Le conseil en stratégie et organisation opérationnelle
* La formation professionnelle continue et le coaching de dirigeants
* L'assistance technique et la gestion opérationnelle de projets d'envergure nationale et régionale.

---
*Développé avec ❤️ pour YA CONSULTING.*
