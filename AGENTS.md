# AGENTS.md

## Stack & layout

- Laravel 12 app (PHP ^8.2) with Vite 6 + Tailwind 4 frontend assets.
- Web-only: all routes live in `routes/web.php`; no API routes.
- Major dirs: `app/Http/Controllers`, `app/Models`, `app/Http/Requests`, `resources/views/<entity>` and `resources/views/practica`, `public/` (vendored AdminLTE assets).
- Not a git repository; the working tree is unversioned.

## Setup

- PHP is provided by XAMPP (`C:\xampp\php\php.exe`); Composer is installed. Node is **not** installed in this environment, so `npm` scripts cannot run here.
- Copy `.env.example` to `.env`, then `php artisan key:generate`. Database is MySQL: `.env` uses `DB_CONNECTION=mysql`, host `127.0.0.1:3306`, database `matricula_alumnos`, user `root`, password `hola`. Leading spaces on the `DB_*` lines were removed.
- On a new MySQL database, `php artisan migrate` creates the Laravel tables and the matriculation schema, including its views. On a database imported from before these migrations, verify that the existing matriculation schema matches `2026_11_25_000000_create_matricula_schema` and register that migration in the `migrations` table with batch `0` before running `php artisan migrate`.

## Commands

- Dev (all processes): `composer dev` (concurrently runs `php artisan serve`, queue listener, pail, and Vite).
- Serve only: `php artisan serve` (http://localhost:8000) plus `npm run dev`.
- Build assets: `npm run build`.
- Tests: `vendor/bin/phpunit` (or `php artisan test`). Single test: `vendor/bin/phpunit --filter 'Tests\\Feature\\ExampleTest::test_the_application_returns_a_successful_response'`; by name: `vendor/bin/phpunit --filter ExampleTest`.
- Format: `vendor/bin/pint` (default rules; no config file).
- Note: the Feature test for `GET /` counts `ciudades`/`nacionalidades` rows, so PHPUnit needs a reachable, populated MySQL DB. `phpunit.xml` leaves `DB_CONNECTION`/`DB_DATABASE` commented, so it falls back to `.env`.

## Conventions & gotchas

- Controllers/models use lowercase-first class names (`Ciudadcontroller`, `Nacionalidadcontroller`) with matching filenames; preserve exact casing in `use` statements and routes.
- Every model sets `$timestamps = false`, an explicit `$table` (Spanish plural, e.g. `ciudades`), and a non-default `$primaryKey` (`id_Ciudades`, `Ci`, `id_Nacionalidades`); the PK is listed in `$fillable` and set manually in controllers.
- Only `Ciudad` and `Nacionalidad` have FormRequest classes; other controllers use plain `Request` or none.
- IDs are commonly computed as `max(pk) + 1` in controllers rather than relying on auto-increment.
- `Detalle_Matricula` and `Detalle_Pago` have composite PKs; `$incrementing=false`. Future CRUD must query/update/delete by both PK columns (no Eloquent `find()` shortcut).
- Views live under `resources/views/<entity>/` and `resources/views/practica/`.

## References

- Laravel 12 skeleton; standard `artisan` commands apply. No CI workflows, lint configs, or other instruction files exist in this repo.
