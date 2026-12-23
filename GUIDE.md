# Basic Frites — Architecture du projet Laravel

## 1. Arborescence du projet

```text
basic-frites/
├── app/
│   ├── Models/
│   │   ├── User.php
│   │   ├── Formule.php
│   │   ├── Abonnement.php
│   │   ├── Activite.php
│   │   └── Reservation.php
│   └── Http/
│       ├── Controllers/
│       │   ├── Auth/
│       │   │   ├── RegisteredUserController.php
│       │   │   └── AuthenticatedSessionController.php
│       │   ├── Admin/
│       │   │   ├── DashboardController.php
│       │   │   ├── UserController.php
│       │   │   ├── FormuleController.php
│       │   │   ├── ActiviteController.php
│       │   │   └── ReservationController.php
│       │   ├── HomeController.php
│       │   ├── ProfileController.php
│       │   ├── AbonnementController.php
│       │   ├── ActiviteController.php
│       │   └── ReservationController.php
│       └── Middleware/
│           └── AdminMiddleware.php
├── database/
│   ├── migrations/
│   │   ├── create_users_table.php
│   │   ├── create_formules_table.php
│   │   ├── create_abonnements_table.php
│   │   ├── create_activites_table.php
│   │   └── create_reservations_table.php
│   └── seeders/
│       ├── DatabaseSeeder.php
│       ├── AdminSeeder.php
│       └── FormuleSeeder.php
├── resources/
│   └── views/
│       ├── layouts/
│       │   ├── app.blade.php
│       │   └── admin.blade.php
│       ├── auth/
│       │   ├── login.blade.php
│       │   └── register.blade.php
│       ├── profile/
│       │   ├── show.blade.php
│       │   └── edit.blade.php
│       ├── abonnements/
│       │   ├── index.blade.php
│       │   ├── show.blade.php
│       │   └── historique.blade.php
│       ├── activites/
│       │   ├── index.blade.php
│       │   └── show.blade.php
│       ├── reservations/
│       │   └── index.blade.php
│       ├── admin/
│       │   ├── dashboard.blade.php
│       │   ├── users/
│       │   │   ├── index.blade.php
│       │   │   └── show.blade.php
│       │   ├── formules/
│       │   │   ├── index.blade.php
│       │   │   ├── create.blade.php
│       │   │   ├── edit.blade.php
│       │   │   └── show.blade.php
│       │   ├── activites/
│       │   │   ├── index.blade.php
│       │   │   ├── create.blade.php
│       │   │   ├── edit.blade.php
│       │   │   └── show.blade.php
│       │   └── reservations/
│       │       └── index.blade.php
│       └── home.blade.php
├── routes/
│   └── web.php
├── public/
│   ├── css/style.css
│   ├── js/script.js
│   └── images/
├── bootstrap/
│   └── app.php
└── .env
```

## 2. Modèles et relations

| Modèle | Attributs principaux | Relations |
| --- | --- | --- |
| `User` | `name`, `email`, `password`, `role` | `hasMany Abonnement`, `hasMany Reservation` |
| `Formule` | `nom`, `description`, `prix`, `duree`, `actif` | `hasMany Abonnement` |
| `Abonnement` | `user_id`, `formule_id`, `date_debut`, `date_fin`, `statut` | `belongsTo User`, `belongsTo Formule` |
| `Activite` | `nom`, `description`, `encadrant`, `date_heure`, `capacite` | `hasMany Reservation` |
| `Reservation` | `user_id`, `activite_id`, `date_reservation` | `belongsTo User`, `belongsTo Activite` |

### Fonctions des modèles

| Modèle | Fonctions |
| --- | --- |
| `User` | `abonnements()`, `reservations()`, `isAdmin()` |
| `Formule` | `abonnements()` |
| `Abonnement` | `user()`, `formule()`, `estActif()` |
| `Activite` | `reservations()`, `placesDisponibles()` |
| `Reservation` | `user()`, `activite()` |

## 3. Contrôleurs et fonctions

### Authentification

| Contrôleur | Fonctions |
| --- | --- |
| `RegisteredUserController` | `create()`, `store()` |
| `AuthenticatedSessionController` | `create()`, `store()`, `destroy()` |

### Utilisateurs et adhérents

| Contrôleur | Fonctions |
| --- | --- |
| `HomeController` | `index()` |
| `ProfileController` | `show()`, `edit()`, `update()` |
| `Admin/UserController` | `index()`, `show()` |

### Abonnements

| Contrôleur | Fonctions |
| --- | --- |
| `AbonnementController` | `index()`, `show()`, `souscrire()`, `mesAbonnements()` |
| `Admin/FormuleController` | `index()`, `create()`, `store()`, `show()`, `edit()`, `update()`, `destroy()` |

### Activités

| Contrôleur | Fonctions |
| --- | --- |
| `ActiviteController` | `index()`, `show()` |
| `Admin/ActiviteController` | `index()`, `create()`, `store()`, `show()`, `edit()`, `update()`, `destroy()` |

### Réservations

| Contrôleur | Fonctions |
| --- | --- |
| `ReservationController` | `index()`, `store()`, `destroy()` |
| `Admin/ReservationController` | `index()`, `show()` |

### Administration

| Contrôleur / middleware | Fonctions |
| --- | --- |
| `DashboardController` | `index()` |
| `AdminMiddleware` | `handle()` |

## 4. Base de données et migrations

Créer les cinq migrations suivantes :

| Migration | Champs principaux |
| --- | --- |
| `users` | `id`, `name`, `email`, `password`, `role` (migration Laravel existante, complétée par `add_role_to_users_table`) |
| `formules` | `id`, `nom`, `description`, `prix`, `duree`, `actif` |
| `abonnements` | `id`, `user_id`, `formule_id`, `date_debut`, `date_fin`, `statut` |
| `activites` | `id`, `nom`, `description`, `encadrant`, `date_heure`, `capacite` |
| `reservations` | `id`, `user_id`, `activite_id`, `date_reservation` |

Le rôle `adherent` est attribué par défaut; le rôle d'administration est `admin`. Les clés étrangères empêchent la suppression d'utilisateurs, de formules ou d'activités qui ont un historique associé. Une contrainte unique interdit à un même utilisateur de réserver deux fois la même activité.

Chaque migration comporte :

- `up()` : création de la table ;
- `down()` : suppression de la table.

### Seeders

| Seeder | Fonction |
| --- | --- |
| `DatabaseSeeder` | `run()` : lance les autres seeders |
| `AdminSeeder` | `run()` : crée un administrateur |
| `FormuleSeeder` | `run()` : crée les formules de test |

## 5. Pages Blade

| Dossier | Fichiers | Fonction |
| --- | --- | --- |
| `layouts` | `app`, `admin` | Structures générales |
| `auth` | `login`, `register` | Connexion et inscription |
| `profile` | `show`, `edit` | Gestion du profil |
| `abonnements` | `index`, `show`, `historique` | Consultation et historique |
| `activites` | `index`, `show` | Catalogue et détails |
| `reservations` | `index` | Mes réservations |
| `admin` | `dashboard` | Tableau de bord |
| `admin/users` | `index`, `show` | Gestion des adhérents |
| `admin/formules` | `index`, `create`, `edit`, `show` | CRUD des formules |
| `admin/activites` | `index`, `create`, `edit`, `show` | CRUD des activités |
| `admin/reservations` | `index` | Consultation des réservations |

## 6. Routes et permissions

Fichier : `routes/web.php`

| Accès | Middleware | Fonctionnalités |
| --- | --- | --- |
| Public | Aucun | Accueil, activités, formules |
| Visiteur | `guest` | Inscription, connexion |
| Adhérent | `auth` | Profil, abonnements, réservations |
| Administrateur | `auth` + `admin` | Gestion des adhérents, formules, activités et réservations |

Enregistrer le middleware `admin` dans `bootstrap/app.php`.

## 7. Règles de gestion essentielles

À intégrer dans les contrôleurs :

### Abonnements

- Un seul abonnement actif par adhérent.
- Calcul automatique de la date d'expiration.
- Conservation de l'historique.

### Réservations

- Interdire les doubles réservations.
- Vérifier les places disponibles.
- Interdire la réservation d'un cours passé.
- Exiger un abonnement actif.
- Permettre l'annulation d'une réservation.

### Administration

- Seuls les administrateurs peuvent gérer les formules et les activités.
- Les adhérents ne peuvent consulter que leurs propres informations.

## 8. Ordre conseillé de développement

Pour éviter les dépendances bloquantes, suivre cet ordre :

| Étape | Travail |
| --- | --- |
| 1 | Création du projet Laravel et configuration MySQL (done) |
| 2 | Création des migrations (done) |
| 3 | Création des modèles et relations (done) |
| 4 | Authentification (inscription, connexion, déconnexion) |
| 5 | Gestion des rôles et middleware |
| 6 | CRUD des formules |
| 7 | CRUD des activités |
| 8 | Gestion des abonnements |
| 9 | Gestion des réservations |
| 10 | Espace administrateur |
| 11 | Création et intégration des vues Blade |
| 12 | Tests et corrections |

## 9. Vérification des consignes du professeur

| Exigence | Réponse dans Basic Frites |
| --- | --- |
| Framework Laravel | Oui |
| Base de données MySQL | Oui |
| Inscription | Oui |
| Connexion | Oui |
| Pages protégées | Oui, middleware `auth` |
| CRUD d'une entité minimum | Oui, formules et activités |
| Migrations | Oui, cinq migrations |
| Minimum trois modèles | Oui, cinq modèles |
| Architecture MVC | Oui |
