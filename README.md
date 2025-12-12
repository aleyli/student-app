# Student App (Minimal)

This repository contains a minimal Laravel-style student app skeleton with routes, controller, model, views, migration, and seeders.

What I added:
- `database/seeders/StudentSeeder.php` — seeds a default student named `franie alely`.
- `database/seeders/DatabaseSeeder.php` — calls the student seeder.
- `resources/views/welcome.blade.php` — simple landing page for `/` route.

Quick steps to run (requires a full Laravel project / Composer / PHP):

1. Install dependencies (from project root):

   composer install

2. Create an SQLite database (optional) and set your `.env` to use it:

   - Create file: `touch database/database.sqlite` (or create with Explorer on Windows)
   - In `.env` set `DB_CONNECTION=sqlite` and remove other DB_* settings or leave blank.

3. Run migrations and seeders:

   php artisan migrate --seed

4. Serve the app:

   php artisan serve

Notes:
- This workspace includes only the application code skeleton (controllers, views, migration, model). Running the app requires a Laravel framework scaffold (composer.json, vendor/, artisan, etc.) which are not present in this subset. If you want, I can also scaffold a minimal composer.json and helper scripts to run with the built-in PHP server.
