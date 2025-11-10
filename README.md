# Mon Projet PHP

Une application PHP MVC légère et sécurisée avec un mini-ORM intégré.

## Structure du Projet
```
app/
  ├── config/        # Configuration de l'application
  ├── controllers/   # Contrôleurs de l'application
  ├── core/         # Composants principaux (Router, Autoloader)
  ├── helpers/      # Fonctions utilitaires
  ├── models/       # Modèles de données
  └── views/        # Vues de l'application
public/             # Point d'entrée et assets publics
storage/            # Fichiers uploadés et logs
```

## Prérequis
- PHP 8.0 ou supérieur
- MySQL 5.7 ou supérieur
# Mon Projet PHP

Small, namespaced PHP MVC project with a lightweight Active-Record mini-ORM, simple auth, and security helpers.

## Table of contents
- Project overview
- Requirements
- Setup
- Routes and usage
- How the mini-ORM works
- Helpers (Security & Logger)
- Troubleshooting
- Next steps & recommendations

## Project overview
This project provides a small, opinionated MVC structure using a custom autoloader, a Router, a BaseController, and a BaseModel (mini-ORM). It includes a `User` model and authentication flows (register/login), CSRF protection, input sanitization helpers, and JSON-line file logging.

Layout (important folders)

```
app/
  ├── config/        # Configuration (app/config/config.php)
  ├── controllers/   # Controllers (App\Controllers\...)
  ├── core/          # Core framework pieces (Autoloader, Router, BaseController, BaseModel)
  ├── helpers/       # Security, Logger, helper functions
  ├── models/        # Data models (App\Models\...)
  └── views/         # View templates and layouts
public/               # Front controller (public/index.php) and web assets
storage/              # logs, cache, uploads (must be writable)
tools/                # small CLI/dev scripts (e.g., DB test)
```

## Requirements
- PHP 7.4+ (recommended 8.0+)
- MySQL (or MariaDB) with PDO driver
- Webserver (Apache, Nginx) or PHP built-in server for dev

## Setup

1. Place the project in your webroot (e.g., `C:\xampp\htdocs\mon_projet_php`).
2. Create a `.env` file in the project root to override DB and app settings (optional but recommended). Example:

```
DB_HOST=localhost
DB_NAME=mon_projet_php
DB_USER=root
DB_PASS=secret
APP_ENV=development
APP_URL=http://localhost:8000
```

3. Update `app/config/config.php` only if you don't use `.env` (not recommended for production).
4. Ensure `storage/logs`, `storage/uploads`, and `storage/cache` directories exist and are writable by PHP.
  - PowerShell example:

```powershell
New-Item -ItemType Directory -Path .\storage\logs, .\storage\uploads, .\storage\cache -Force
```

5. Create the database and `users` table (see Database section below).
6. Start your webserver and open the app URL, or run the built-in server for development:

```powershell
php -S localhost:8000 -t public
```

## Database — users table (SQL)
Run these SQL statements in phpMyAdmin or MySQL CLI to create the DB and table matching the app schema:

```sql
CREATE DATABASE IF NOT EXISTS `mon_projet_php` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `mon_projet_php`;

CREATE TABLE `users` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `email` VARCHAR(255) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('user','admin') NOT NULL DEFAULT 'user',
  `active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `last_login` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `email_idx` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
```

## Routes & endpoints
Routes are registered in `public/index.php` (simple mapping). Important endpoints:

- `/` or `/home` → HomeController@index
- `/login` → UserController@login (GET shows form, POST authenticates)
- `/register` → UserController@register (GET shows form, POST registers user)
- `/logout` → UserController@logout
- `/dashboard` → UserController@dashboard (requires login)
- `/profile/update` → UserController@updateProfile (POST)

Controller methods inspect request method (POST/GET) themselves.

## How authentication works
- Registration: POST `/register` with `_csrf`, `email`, `password`, `confirm_password`. Controller validates and saves `User` (password hashed with `password_hash()`).
- Login: POST `/login` with `_csrf`, `email`, `password`. `User::authenticate()` verifies password, sets `last_login`, and controller stores `user_id`, `user_email`, `user_role` in `$_SESSION`.

## Mini-ORM (BaseModel)
- Features: `find($id)`, `all()`, `where(conditions, params)`, `save()`, `delete()`.
- Models declare `protected static $table` and `protected $fillable` for writable fields.
- Hydration: query results are converted into model instances by `hydrateRows()`.
- DB connection: read from `app/config/config.php` and can be overridden by environment variables `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`.

## Helpers
- `App\Helpers\Security`: CSRF token generation/validation, input sanitization, password validation rules, file upload checks.
- `App\Helpers\Logger`: Singleton logger writing JSON-line log entries to `storage/logs/app-YYYY-MM-DD.log` with rotation.

## Troubleshooting

1. PDO Access denied (common):
  - Error: `SQLSTATE[HY000] [1045] Access denied for user '...'@'localhost'`
  - Fix: Verify `.env` or `app/config/config.php` DB credentials. Create/grant the DB user if needed:

```sql
CREATE USER 'app_user'@'localhost' IDENTIFIED BY 'strong_password';
GRANT ALL PRIVILEGES ON mon_projet_php.* TO 'app_user'@'localhost';
FLUSH PRIVILEGES;
```

2. Silent `save()` failures:
  - Check `storage/logs/app-YYYY-MM-DD.log` for 'Erreur d\'insertion' entries.
  - Ensure `storage/logs` exists and PHP can write to it.

3. Missing views or controller errors:
  - Ensure namespaces and file paths match (Autoloader maps `App\` → `app/`).

4. CSRF errors:
  - Ensure sessions are enabled and `_csrf` hidden input is included in POST forms.

## Development & diagnostics
- Lint a file:

```powershell
php -l "c:\\xampp\\htdocs\\mon_projet_php\\app\\models\\User.php"
```

- Test DB connection (if `tools/test_db.php` exists):

```powershell
php -f "c:\\xampp\\htdocs\\mon_projet_php\\tools\\test_db.php"
```

