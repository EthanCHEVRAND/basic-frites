# Basic Frites

Application Laravel 13 de gestion des adhérents, abonnements, activités et réservations.

## Prérequis sous WSL Arch Linux

- PHP 8.3 ou supérieur, avec l'extension PDO MySQL
- Composer
- Apache, avec `mod_php`
- MySQL ou MariaDB

Arch Linux est une distribution rolling release : les paquets doivent être installés avec une mise à niveau complète du système.

```sh
sudo pacman -Syu --needed php php-apache apache composer mariadb
```

Activer le module PHP d'Apache dans `/etc/httpd/conf/httpd.conf` : utiliser `mpm_prefork` à la place de `mpm_event`, charger `modules/libphp.so` et inclure `conf/extra/php_module.conf`. Vérifier aussi que `extension=pdo_mysql` est activée dans `/etc/php/php.ini`.

Démarrer les services :

```sh
sudo systemctl enable --now mariadb httpd
```

## Installation de l'application

Depuis la racine du projet :

```sh
cp .env.example .env
composer install
php artisan key:generate
```

Le fichier `.env` local contient la configuration et la clé de l'application ; il n'est pas versionné.

## Base de données MySQL/MariaDB

Ouvrir une session MariaDB avec un compte administrateur (par exemple `mariadb -u root -p`, selon la configuration locale) :

```sh
mariadb -u root -p
```

Puis exécuter dans le client SQL :

```sql
CREATE DATABASE basic_frites CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'basic_frites'@'localhost' IDENTIFIED BY 'basic_frites';
GRANT ALL PRIVILEGES ON basic_frites.* TO 'basic_frites'@'localhost';
```

La configuration `.env.example` correspond à ces paramètres : base `basic_frites`, utilisateur `basic_frites`, mot de passe local `basic_frites`, hôte `127.0.0.1` et port `3306`. Ces identifiants sont réservés au développement et ne doivent pas être réutilisés en production.

Appliquer les migrations présentes :

```sh
php artisan migrate
```

Les migrations propres aux fonctionnalités Basic Frites seront ajoutées selon l'ordre décrit dans [GUIDE.md](GUIDE.md).

## Lancer l'application

Pour le développement local :

```sh
php artisan serve
```

L'application est alors disponible à l'adresse indiquée par Artisan, généralement `http://127.0.0.1:8000`.
