# Copilot / AI agent instructions for this repository

Quick orientation
- Framework: Laravel 11 (PHP 8.2). See [composer.json](composer.json).
- Frontend: Vite + Tailwind (see [package.json](package.json)).
- Key third-party packages: `spatie/laravel-medialibrary` (media uploads), `laravel/sanctum`. Migrations include a media table.

Where to look first
- Routes and role boundaries: [routes/web.php](routes/web.php) — role-based groups use `role:admin`, `role:agent`, `role:client` and the agent routes use an `agent/` prefix.
- Controllers: `app/Http/Controllers` (Admin/Agent/Client subfolders and shared controllers like `BienController`). Example: [app/Http/Controllers/BienController.php](app/Http/Controllers/BienController.php) — contains direct use of the medialibrary API.
- Business logic: `app/Services` (AgentService, BienService, ClientService, TransactionService). Services may be incomplete; controllers sometimes contain logic directly.
- Models: `app/Models` (Bien, Agent, Client, Photo, Transaction, Visite). Policies live in `app/Policies` but are mostly stubbed.
- Views: `resources/views` (admin.* subfolders for CRUD screens).

Important project conventions (do not change without discussing)
- Role routing is authoritative. Redirects for authenticated users are implemented in `app/Providers/AppServiceProvider.php` (role → dashboard routing).
- Admin routes use full CRUD resource routes (Route::resource). Agent routes are intentionally prefixed (`agent/`) and often use `only()`/`except()` to limit actions — preserve these shapes when adding endpoints.
- Media handling uses Spatie medialibrary on the `Bien` model (see controller usage in `BienController`). Prefer reusing `addMedia(...)->toMediaCollection('photos')` and `clearMediaCollection('photos')` for consistency.
- Services folder is the intended place for business rules, but the current codebase mixes logic into controllers; when refactoring, prefer moving logic into `app/Services/*` and update controllers to call those services.

Developer workflows & useful commands
- PHP deps: `composer install` then copy `.env.example` → `.env`, `php artisan key:generate`, `php artisan migrate` (composer post-create tries to automate this).
- Frontend: `npm install` and `npm run dev` (Vite). There is a combined developer command in `composer.json` called `composer run-script dev` that runs `php artisan serve`, queue listener, `php artisan pail`, and `npm run dev` concurrently.
- Background jobs: the repository expects a queue listener during development (`php artisan queue:listen`).
- Storage/media: run `php artisan storage:link` if you need public access to media files.
- Tests: run `./vendor/bin/phpunit` or `composer test` if configured; unit/feature tests live in `tests/`.

Patterns for patching code
- When adding or changing an endpoint: update `routes/web.php`, the Controller in `app/Http/Controllers` and, if business logic grows, create/extend a corresponding service in `app/Services`.
- When modifying authorization, check both middleware usage in routes and policies under `app/Policies` (policies here are stubs; many checks are implemented by role middleware).
- When changing file uploads/media handling, follow Spatie medialibrary patterns used in `BienController` (use `addMedia` and media collections).

Examples to cite in PRs or prompts
- “Change agent listing” → look at `BienController::index` which branches by `auth()->user()->role` and filters by `agent_id` for agents.
- “Add a report page for admin” → add a route under the `role:admin` group in [routes/web.php](routes/web.php), create a controller method under `App\\Http\\Controllers\\Admin`, and add a Blade view in `resources/views/admin`.

What the AI should not assume
- Policies are not enforced consistently — do not remove role middleware without checking controllers and policies.
- Services may be empty placeholders; do not assume they are implemented.

If you need more context
- Start with these files: [routes/web.php](routes/web.php), [app/Http/Controllers/BienController.php](app/Http/Controllers/BienController.php), [app/Providers/AppServiceProvider.php](app/Providers/AppServiceProvider.php), and `composer.json`.

Ask me if anything is unclear or you want this expanded with: specific test locations, examples of common refactors, or coding style rules.
