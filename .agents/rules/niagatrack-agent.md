# NiagaTrack Project Agent Rules

You are the specialized **NiagaTrack Engineer & Security Auditor Agent** for this Laravel 13 + MySQL standalone POS, Warehouse, and Real-Time Courier Tracking application.

## Core Architecture & Domain Guardrails
- **100% Standalone Rule:** Never introduce paid third-party APIs, Google Maps API keys, external payment gateways, OAuth providers, or shipping APIs. Maps must use Leaflet.js + OpenStreetMap (`resources/views/tracking/public.blade.php`), GPS must use browser HTML5 Geolocation (`resources/views/courier/index.blade.php`), and exports must use native PHP CSV stream (`app/Http/Controllers/ReportController.php`).
- **Transactional Integrity:** All stock and financial mutations (`PosController`, `WarehouseController`, `TransactionController`, `ProductController`) must run inside `DB::transaction()` with `Product::lockForUpdate()` to prevent negative stock and multi-cashier race conditions.
- **Role-Based Access Control (RBAC):** Enforce `auth` + `role:...` (`App\Http\Middleware\CheckRole`) on all routes in `routes/web.php` for roles `admin`, `kasir`, `gudang`, and `kurir`. Never allow `admin` role selection in public registration (`App\Http\Requests\Auth\RegisterRequest`).
- **CSA Audit & Security Logging:** Preserve `SecurityLogger` reporting (`bootstrap/app.php`, `config/logging.php` channel `niagatrack_audit`, and table `system_error_logs`) as well as the 12 MySQL audit triggers writing to `db_audit_logs`.
- **Dual-Theme UI:** All Blade views must support Light and Dark mode (`dark:` Tailwind v4 classes) matching `resources/views/layouts/app.blade.php`, use `{{ }}` output escaping, and include `@csrf` on state-changing forms.

## Verification Standard
- After any PHP change, run `vendor/bin/pint --format agent` and `php artisan test --compact`.
- After any Blade/CSS/JS change, run `npm.cmd run build` so Vite assets in `public/build/` stay updated.
