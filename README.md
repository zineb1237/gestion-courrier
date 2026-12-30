# Gestion des Courriers — Wilaya de la Région de Laâyoune Sakia El Hamra

Application web simple, moderne et organisée développée avec **Laravel 13**, inspirée du **rapport de stage technique (DUT Génie Informatique, EST Laâyoune, 2023/2024)** portant sur la mise en place d'un système de gestion électronique des courriers (GEC) pour le bureau d'ordre de la **Wilaya de la Région de Laâyoune Sakia El Hamra**.

Elle reprend l'ensemble des fonctionnalités décrites dans le rapport avec une **nouvelle interface en grille responsive**, un code propre et modulaire, et une base de données normalisée.

---

## Fonctionnalités principales

- **Authentification sécurisée** par nom d'utilisateur (ou e-mail), mot de passe haché (`bcrypt`) et sélection du profil d'accès (**Administrateur** / **Agent bureau d'ordre**), avec option d'affichage du mot de passe.
- **Tableau de bord Administrateur** :
  - Indicateurs clés (total des courriers Départ, Arrivée, total global, nombre d'utilisateurs).
  - Graphiques interactifs (**Chart.js**) : répartition par type de courrier, répartition par division, flux Départ / Arrivée, répartition des utilisateurs par rôle.
  - Aperçu des derniers courriers enregistrés.
- **Gestion des Courriers Départ** :
  - Ajout, modification, suppression (avec confirmation) et recherche rapide paginée.
  - Champs : N° du courrier, Type, Date de départ, Division concernée, Destinataire, Objet, Observation et pièce jointe scannée (PDF, JPG, PNG).
- **Gestion des Courriers Arrivée** :
  - Même ergonomie que le registre Départ avec le champ spécifique **N° d'arrivée** et le libellé **Expéditeur**.
- **Ajout rapide de référentiels** :
  - Modales intégrées directement dans les formulaires pour ajouter un nouveau **Type de courrier** ou une nouvelle **Division**.
- **Gestion sécurisée des pièces jointes** :
  - Stockage privé (`storage/app/private/courriers`) accessible uniquement via une route authentifiée (`/courriers/{courrier}/download`).
- **Recherche avancée & Impression** :
  - Filtrage multi-critères (N° courrier, Direction, Type, Division, Plage de dates, Mot-clé).
  - Mise en page d'impression dédiée (`@media print`) masquant la navigation et les actions.
- **Gestion des Utilisateurs (Administrateur uniquement)** :
  - CRUD complet (Nom, Prénom, E-mail, Nom d'utilisateur, Mot de passe, Rôle `admin` / `agent`).
  - Protection contre la suppression de son propre compte connecté.

---

## Matrice des privilèges

| Fonctionnalité | Administrateur | Agent Bureau d'ordre |
|---|:---:|:---:|
| S'authentifier / Se déconnecter | ✓ | ✓ |
| Enregistrer un courrier (Départ / Arrivée) | ✓ | ✓ |
| Modifier / Supprimer un courrier | ✓ | ✓ |
| Ajouter un type ou une division | ✓ | ✓ |
| Rechercher & Imprimer la liste | ✓ | ✓ |
| Télécharger une pièce jointe | ✓ | ✓ |
| Consulter le tableau de bord statistique | ✓ | — |
| Gérer les utilisateurs et leurs rôles | ✓ | — |

---

## Modélisation UML

### Diagramme de classes (simplifié)

```mermaid
classDiagram
    class User {
        +int id
        +string nom
        +string prenom
        +string username
        +string email
        +string password
        +string role
        +isAdmin() bool
    }

    class Courrier {
        +int id
        +string direction
        +string numero_courrier
        +string numero_arrivee
        +date date_courrier
        +string correspondant
        +string objet
        +text observation
        +string fichier_path
        +string fichier_nom_original
    }

    class TypeCourrier {
        +int id
        +string libelle
    }

    class Division {
        +int id
        +string code
        +string nom
    }

    User "1" --> "0..*" Courrier : enregistre
    TypeCourrier "1" --> "0..*" Courrier : classe
    Division "1" --> "0..*" Courrier : concerne
```

### Diagramme de cas d'utilisation

```mermaid
flowchart LR
    Agent(["Agent Bureau d'ordre"])
    Admin(["Administrateur"])

    subgraph GEC["Système de Gestion des Courriers"]
        Auth["S'authentifier"]
        Depart["Gérer Courriers Départ"]
        Arrivee["Gérer Courriers Arrivée"]
        Search["Recherche Avancée & Impression"]
        Ref["Ajouter Types & Divisions"]
        Dash["Tableau de bord & Statistiques"]
        Users["Gérer les Utilisateurs"]
    end

    Agent --> Auth
    Agent --> Depart
    Agent --> Arrivee
    Agent --> Search
    Agent --> Ref

    Admin --> Agent
    Admin --> Dash
    Admin --> Users
```

---

## Stack technique

- **Backend** : PHP 8.4+, Laravel 13
- **Base de données** : SQLite (prête à l'emploi par défaut) ou MySQL (WAMP / XAMPP / Laragon)
- **Frontend** : Blade, CSS Grid responsive personnalisé (`public/css/app.css`), Chart.js (CDN)
- **Tests** : PHPUnit (`tests/Feature/GestionCourrierTest.php`)

---

## Structure du projet

```text
app/
├── Http/
│   ├── Controllers/
│   │   ├── AuthController.php        # Connexion / Déconnexion par rôle
│   │   ├── DashboardController.php   # KPI & données des graphiques (Admin)
│   │   ├── CourrierController.php    # CRUD Départ/Arrivée, upload, recherche, types/divisions
│   │   └── UserController.php        # CRUD Utilisateurs (Admin)
│   └── Middleware/
│       └── AdminMiddleware.php       # Restriction d'accès administrateur
└── Models/
    ├── Courrier.php
    ├── Division.php
    ├── TypeCourrier.php
    └── User.php
database/
├── migrations/                       # Schéma SQL (users, type_courriers, divisions, courriers)
└── seeders/DatabaseSeeder.php        # Comptes, types, divisions et courriers d'exemple
public/css/app.css                    # Design system (grille responsive + @media print)
resources/views/
├── auth/login.blade.php              # Page d'authentification
├── courriers/
│   ├── manage.blade.php              # Interface unifiée Départ & Arrivée + modales
│   └── search.blade.php              # Recherche avancée & impression
├── dashboard/index.blade.php         # Tableau de bord statistique
├── layouts/app.blade.php             # Layout principal (sidebar + topbar)
├── partials/pagination.blade.php     # Pagination personnalisée
└── users/index.blade.php             # Gestion des utilisateurs
routes/web.php                        # Routes web protégées par middleware
tests/Feature/GestionCourrierTest.php # Tests fonctionnels complets
```

---

## Installation & Démarrage

### 1. Cloner le dépôt

```bash
git clone https://github.com/zineb1237/gestion-courrier.git
cd gestion-courrier
```

### 2. Installer les dépendances et configurer l'environnement

```bash
composer install
cp .env.example .env
php artisan key:generate
```

### 3. Configurer la base de données

**Option A — SQLite (recommandé pour tester rapidement)**

Créez le fichier SQLite (si inexistant) :

```bash
touch database/database.sqlite
```

*(Sous Windows PowerShell : `New-Item database/database.sqlite -ItemType File`)*

**Option B — MySQL (WAMP / XAMPP)**

Modifiez `.env` :

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=gestion_courrier
DB_USERNAME=root
DB_PASSWORD=
```

Créez ensuite une base de données `gestion_courrier` dans phpMyAdmin.

### 4. Exécuter les migrations et les seeders

```bash
php artisan migrate --seed
```

### 5. Lancer le serveur de développement

```bash
php artisan serve
```

Ouvrez ensuite [http://127.0.0.1:8000](http://127.0.0.1:8000) dans votre navigateur.

---

## Comptes de démonstration

| Rôle | Nom d'utilisateur | Mot de passe | Redirection après connexion |
|---|---|---|---|
| **Administrateur** | `admin` | `admin1234` | `/dashboard` |
| **Agent bureau d'ordre** | `agent` | `agent1234` | `/courriers/depart` |

> **Note de sécurité** : pensez à modifier ces mots de passe avant toute mise en production.

---

## Lancer les tests automatisés

```bash
php artisan test
```

---

## Historique des étapes (Commits Git)

Le projet a été construit et poussé étape par étape :

1. `chore: initial Laravel project setup` — Initialisation de Laravel 13 et du dépôt Git.
2. `feat: database schema, models and seeders` — Migrations, modèles Eloquent, factory et jeu de données.
3. `feat: authentication, role middleware and login screen` — Authentification, gestion des rôles et page de connexion.
4. `feat: modern layout grid and admin dashboard with charts` — Nouvelle grille responsive, sidebar et tableau de bord Chart.js.
5. `feat: courriers depart and arrivee CRUD with file uploads and modals` — Gestion complète des courriers Départ/Arrivée, upload/téléchargement privé et ajout rapide Types/Divisions.
6. `feat: advanced search with print view and admin user management` — Recherche multi-critères imprimable et administration des utilisateurs.
7. `docs: add complete French README and feature tests` — Documentation complète et tests fonctionnels PHPUnit.

---

## Auteures du rapport d'origine

- **Mlle. ElFarissi Zineb**
- **Mlle. Fatima Ezzahrae Baiha**

**Établissement** : École Supérieure de Technologie — Laâyoune (Université Ibn Zohr, Agadir)  
**Organisme d'accueil** : Wilaya de la Région de Laâyoune Sakia El Hamra  
**Année universitaire** : 2023/2024
