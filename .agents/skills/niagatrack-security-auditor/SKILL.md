---
name: niagatrack-security-auditor
description: >-
  Use this skill when performing white-box security audits, RBAC authorization reviews,
  CSA compliance checks, or running defensive verification tests on the NiagaTrack codebase.
---

# NiagaTrack Security Auditor Skill

Follow this structured verification procedure whenever auditing or testing security in **NiagaTrack**.

## 1. Inspect Security Controls in Codebase
1. **Routing & Rate Limiting:** Check `routes/web.php` for `auth`, `role:...` (`CheckRole`), and `throttle:...` middleware on authentication and public API routes.
2. **Authorization & Ownership:**
   - Verify `App\Http\Middleware\CheckRole` blocks unauthorized roles with HTTP `403` and logs via `App\Services\SecurityLogger`.
   - Verify controller-level ownership checks in `CourierController` (`courier_id === $user->id`), admin-only void in `TransactionController::voidTransaction`, and self-deactivation protection in `UserController`.
3. **Input Validation & Business Logic:**
   - Inspect all classes under `app/Http/Requests/` (`StoreTransactionRequest`, `RegisterRequest`, `UpdateLocationRequest`, `StockOpnameRequest`, `UpdateProfileRequest`).
   - Verify `PosController::store` validates stock with `lockForUpdate()`, rejects excessive discounts (`discount > subtotal`), and derives unit prices server-side via `Product::getPriceForQty()`.
4. **Injection & Output Escaping:**
   - Scan `resources/views/` for unescaped `{!! ... !!}` directives and missing `@csrf` tokens.
   - Verify inline JSON embeds use `JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP`.
   - Verify `ReportController::exportCsv` neutralizes spreadsheet formula prefixes (`=`, `+`, `-`, `@`).
5. **CSA Audit & Triggers:**
   - Verify `bootstrap/app.php` logs exceptions and HTTP `401`/`403`/`419`/`429` events via `SecurityLogger`.
   - Inspect `information_schema.TRIGGERS` for active `db_audit_logs` triggers on `products`, `transactions`, `stock_movements`, `users`, and `system_error_logs`.

## 2. Run Defensive Verification Suite
Run the security and workflow test suites:
```powershell
php artisan test --compact tests/Feature/CsaSecurityTest.php
php artisan test --compact tests/Feature/SecurityPenetrationTest.php
php artisan test --compact
```

## 3. Code Style & Build Check
```powershell
vendor\bin\pint --format agent
npm.cmd run build
```
