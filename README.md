# Affiliate App Directory Platform (latestyonoapp)

A production-grade Laravel 12 backend + admin panel for an affiliate **App Directory** —
the kind of site that lists earning/referral apps (e.g. `latestyonoapp.com`).

Built with a strict **Repository + Service** architecture, **API versioning**, and a
premium Tailwind admin dashboard.

---

## Architecture

```
HTTP (API / Web)
      │
      ▼
Controllers ──────────────► Form Requests (validation)
  Api\V1\PublicAppController        Admin\StoreAppRequest
  Admin\AdminAppController          Admin\UpdateAppRequest
      │
      ▼
AppService  ◄─── business rules, file upload/purge, transactions
      │
      ▼
AppRepositoryInterface  ◄── bound in RepositoryServiceProvider
      │
      ▼
AppRepository (Eloquent) ──► AppListing model ──► `apps` table
```

* **Dependency Injection** — repository injected into service, service into controllers,
  all via constructor injection.
* **API Versioning** — every public endpoint lives under `/api/v1/...`. Add a parallel
  `Api\V2` controller + `Route::prefix('v2')` group for v2 without touching v1.
* **Repository pattern** — `App\Repositories\Contracts\AppRepositoryInterface`
  implemented by `App\Repositories\Eloquent\AppRepository`. No layer above the repository
  touches Eloquent directly.
* **Service layer** — `App\Services\AppService` owns business rules, logo upload to the
  `public` disk (UUID filenames), and physical purge of old/orphaned logos on update/delete.

> **Laravel 11/12 note:** route group `->namespace()` was removed from the framework, so
> controllers are referenced by fully-qualified class (`[PublicAppController::class, 'index']`)
> — the modern, equivalent way to express the requested `namespace('Api\V1')` grouping.
> API routing is registered in `bootstrap/app.php` (`api:` + `apiPrefix: 'api'`).

---

## Key files

| Layer | Path |
|-------|------|
| Migrations | `database/migrations/2026_06_01_000001_create_apps_table.php`, `..._000002_create_site_settings_table.php` |
| Models | `app/Models/AppListing.php`, `app/Models/SiteSetting.php` |
| Observer | `app/Observers/AppListingObserver.php` (auto slug) |
| Repository | `app/Repositories/Contracts/AppRepositoryInterface.php`, `app/Repositories/Eloquent/AppRepository.php` |
| Service | `app/Services/AppService.php` |
| Form Requests | `app/Http/Requests/Admin/StoreAppRequest.php`, `UpdateAppRequest.php` |
| API Resource | `app/Http/Resources/V1/AppResource.php` |
| Public API | `app/Http/Controllers/Api/V1/PublicAppController.php` |
| Admin CRUD | `app/Http/Controllers/Admin/AdminAppController.php` |
| Admin dashboard / auth | `app/Http/Controllers/Admin/DashboardController.php`, `Auth/LoginController.php` |
| Container binding | `app/Providers/RepositoryServiceProvider.php` |
| Routes | `routes/api.php`, `routes/web.php` |
| Admin UI | `resources/views/admin/**` |

---

## Setup

```bash
# environment is already initialised by `laravel new`
php artisan key:generate   # (already run)

# database — defaults to SQLite (database/database.sqlite, zero-config).
# To use MySQL on Laragon instead, set in .env:
#   DB_CONNECTION=mysql
#   DB_DATABASE=latestyonoapp
#   DB_USERNAME=root
#   DB_PASSWORD=
# then create the schema: mysql -u root -e "CREATE DATABASE latestyonoapp"

# storage symlink (serves uploaded logos)
php artisan storage:link

# migrate + seed sample apps, admin user, and site settings
php artisan migrate:fresh --seed

# run
php artisan serve
```

### Default admin login
```
URL:      /admin/login
Email:    admin@latestyonoapp.com
Password: password
```
Change this immediately for any real deployment.

---

## Public API (v1)

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/v1/apps` | Active listings split into `all_apps` + `hot_apps` |
| GET | `/api/v1/apps/{slug}` | Single app by slug (safe 404 envelope if missing) |
| GET | `/api/v1/settings` | Global key/value settings (Telegram links, notifications…) |
| POST | `/api/v1/auth/login` | Exchange credentials for a Sanctum bearer token → `{ token, user }` |
| GET | `/api/v1/auth/me` | Current user (requires `Authorization: Bearer <token>`) |
| POST | `/api/v1/auth/logout` | Revoke the current token (requires bearer token) |

Token auth uses **Laravel Sanctum** personal access tokens (`auth:sanctum` guard).
Send the issued token as `Authorization: Bearer <token>` on protected routes.

Response envelope:
```json
{ "success": true, "data": { "all_apps": [], "hot_apps": [] }, "meta": { "all_count": 5, "hot_count": 2 } }
```

---

## Admin panel (`/admin`)

* Session-authenticated (default `users` table / web guard).
* Sidebar layout with analytics cards (total / active / hot / inactive).
* Data grid with logo thumbnails, Hot/Active badges, edit & delete actions.
* Create/Edit forms with a vanilla-JS real-time logo preview and 2MB / mime-type
  client + server validation.

---

## Data-integrity guarantees

* Logo uploads are stored as `apps/logos/<uuid>.<ext>` on the `public` disk.
* On **update** with a new logo, the previous file is deleted **after** the row commits.
* On **delete**, the row's logo is physically removed from disk.
* Slugs are generated by `AppListingObserver` with collision-proof suffixing, and only
  regenerated when the title changes.
* Writes run inside DB transactions in `AppService`.
