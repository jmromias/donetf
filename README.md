# Don Framework (Donetf)

A lightweight, user-friendly **Hybrid PHP + Vanilla JS Single-Shell SPA Starter** extracted from the `jtcdi` architecture, enhanced with a simple CLI (`don`), prepared-statement database helpers, enforced role/module access, and a clean SQL/PHP migration system.

## Quick Start (No WAMP Needed by Default!)

Install via Composer:
```bash
composer create-project jmromias/donetf my-app
cd my-app
```
Or clone via Git:
```bash
git clone https://github.com/jmromias/donetf.git my-app
cd my-app
```

1. Run migrations + demo seeder (automatically creates `.env` and `database/donetf.sqlite` on a fresh clone):
   ```bash
   php don migrate --seed
   ```
   *(To use MySQL/WAMP instead of SQLite, edit `.env` and set `DB_DRIVER=mysql`, `DB_PORT=3308` or `3306`, `DB_NAME=donetf_db`.)*
2. Start the dev server (or open `http://localhost/donetf` in WAMP):
   ```bash
   php don serve 8000
   ```
3. Sign in with demo credentials:
   - **Admin (Level 9):** `admin` / `admin123`
   - **Staff (Level 1):** `staff` / `staff123`

## Folder Structure

- `don` — CLI runner (`migrate`, `migrate:rollback`, `migrate:fresh`, `migrate:status`, `db:seed`, `make:migration`, `make:module`, `serve`)
- `index.php` — Minimal entry point that boots the core and renders `modules/Layout/AppLayout.php`
- `core/` — Framework kernel:
  - `bootstrap.php` — `.env` loader (supports `vlucas/phpdotenv` or built-in fallback), session, config, helpers
  - `Database.php` — `db_connect()`, `db_query()`, `db_one()`, `db_exec()` (prepared `PDO` supporting SQLite & MySQL)
  - `Auth.php` — Session auth + `auth_require()` RBAC gate (`9` Admin, `5` Manager, `1` Staff)
  - `Layout.php` — `don_layout_part()` helper for global layout parts
  - `Padala.php` — `padala_parts()` / `padala_json()` request helper
  - `MenuHelper.php` — Unified top menu & module switcher
  - `Migrator.php` — Batch migration engine (`don_migrations` table)
  - `donetf.js` — Client SPA engine (`$i`, `$v`, `fFetchPageNow`, `fThenDoFunction`, `fSwitchFolder`, `fEnsureCss`, theme picker)
- `config/` — `app.php` and `modules.php` (module registry & `min_level` rules)
- `database/migrations/` — Simple PHP files returning `['up' => ..., 'down' => ...]`
- `database/seeders/` — `DatabaseSeeder.php`
- `modules/` — Self-contained feature modules:
  - `Layout/` — Global shell module (`AppLayout.php`, `Header.php`, `Footer.php`, `Modal.php`)
  - `Home/`, `Auth/`, `Items/`, `Users/` — Each feature module uses `<Module>.js` + pure HTML layout `<Module>.html` + optional `<Module>.css` + PHP endpoints (`*Menu.php`, `Show*.php`, `*Info.php`, `CUD*.php`)

## Migration Format (Simple & Non-Bloated)

Create a migration:
```bash
php don make:migration create_orders_table
```

Each migration file simply returns an array with `up` and `down` (SQL string, array of SQL strings, or `function (mysqli $db)`):
```php
<?php

return [
    'up' => "CREATE TABLE IF NOT EXISTS `orders` (
        `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        `order_no` VARCHAR(50) NOT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
    'down' => "DROP TABLE IF EXISTS `orders`",
];
```

## Module Scaffolding

Generate a complete CRUD-ready module (`modules/Orders/`):
```bash
php don make:module Orders
```
It creates `Orders.js`, `Orders.html`, `Orders.css`, `OrdersMenu.php`, `ShowOrders.php`, `OrdersInfo.php`, `CUDOrders.php`, and registers `Orders` in `config/modules.php`.

