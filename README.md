# Vasavi Pipes Stores Management System

Internal Stores application. Laravel 13 / PHP 8.3+ / MySQL (MariaDB compatible) / Blade + Livewire 4 /
Tailwind CSS 4. Built as a modular monolith.

The approved requirements baseline, database design, UI/UX specification and decision register live in the
parent documentation pack (`../docs`, `../DECISION_REGISTER.md`).

## Environment recorded for this installation

| Component | Version |
|---|---|
| PHP (CLI) | 8.4.28 NTS, extensions: pdo_mysql, pdo_sqlite, mbstring, openssl, curl, fileinfo, intl, gd, zip, sodium |
| Composer | 2.11.3 |
| Laravel | 13.11 (`laravel/framework` ^13.17) |
| Livewire | 4.4 |
| Database (local) | MariaDB 10.4.32 (XAMPP) |
| Node / npm | 24.20.0 / 11.19.0 |

Record the exact versions of the Hostinger pilot environment here once the pilot deployment is verified.

## Local setup

```sh
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm install && npm run build
php artisan serve --host=127.0.0.1 --port=8000
```

`APP_TIMEZONE` is `Asia/Kolkata` (decision U-16). Dates display as `dd-MMM-yyyy`.

### Accounts

`migrate --seed` creates synthetic accounts for **local/testing only**:

| Role | Email | Password |
|---|---|---|
| Admin | admin@vasavipipes.test | `password` (or `SEED_PASSWORD`) |
| Stores Operator | operator@vasavipipes.test | `password` (or `SEED_PASSWORD`) |

Pilot and production must not be seeded. Provision the first Admin with:

```sh
php artisan sms:create-admin
```

## Tests

```sh
php artisan test
```

The suite runs on SQLite in-memory by default (no credentials in committed config). To run it against
MySQL, override the connection for the run:

```sh
DB_CONNECTION=mysql DB_DATABASE=vasavi_sms_testing DB_USERNAME=... DB_PASSWORD=... php artisan test
```

## Status

**Phase 1 complete.** Delivered: project bootstrap, MySQL schema for `users` / `audit_logs` /
`application_settings`, authentication, roles and server-side authorisation, role-aware navigation shell,
settings service, document-number formatting (U-10), date formatting (U-16), audit service, seeder split.

Not yet built (by design): masters and approvals (Phase 2), stock engine and opening stock (Phase 3),
inward/outward (Phase 4), returns (Phase 5), adjustments (Phase 6), attachments (Phase 7), dashboard
metrics and reorder alerts (Phase 8), reports and exports (Phase 9).
