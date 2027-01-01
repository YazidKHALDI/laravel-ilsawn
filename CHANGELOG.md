# Changelog

## v1.2.0 - 2027-01-01

### Security

- **Access is checked on every Livewire request** — the `LaravelIlsawn::auth()` callback (or the
  legacy `viewIlsawn` gate) only ran when the page was loaded. Someone whose access was revoked
  could keep editing translations from a page that was already open. They now get a 403.
- **Livewire 3.8.12+ or 4.4.14+ is required** — earlier releases have known vulnerabilities,
  including a critical remote code execution in 4.3.2 to 4.4.13
  ([GHSA-cj62-77f8-5j8p](https://github.com/livewire/livewire/security/advisories/GHSA-cj62-77f8-5j8p)).
  Run `composer update yazidkhaldi/laravel-ilsawn livewire/livewire` to upgrade.

### Changed

- The test suite now also runs on Laravel 13.

## v1.1.1 - 2026-11-08

### Fixed

- **Apps that published `IlsawnServiceProvider` before v1.1.0 got a 403 in production** —
  v1.1.0 dropped the `viewIlsawn` gate without a fallback, so such apps were silently denied
  everywhere except the local environment. The gate is honoured again when no
  `LaravelIlsawn::auth()` callback is registered (logged-in users only). It is deprecated:
  prefer `LaravelIlsawn::auth()`.

### Docs

- The Authorization section of the README documents `LaravelIlsawn::auth()` instead of the gate.

## v1.1.0 - 2026-04-20

### Changed

- **Telescope-style authorization** — replaced the `viewIlsawn` Gate with `LaravelIlsawn::auth()`.
  In local environment access is always granted (no login required).
  In production, register a callback in your published `IlsawnServiceProvider`:
  ```php
  LaravelIlsawn::auth(function (Request $request) {
      return $request->user() && in_array($request->user()->email, [
          'you@example.com',
      ]);
  });
  ```
  > **Upgrade note:** if you published `IlsawnServiceProvider` before v1.1.0, replace the `Gate::define('viewIlsawn', ...)` block with the `LaravelIlsawn::auth()` call above.

## v1.0.2 - 2026-03-12

### Bug fix

- **Fixed STDIN crash on Scan button** — the scan action was calling
  `ilsawn:generate --remove-duplicates` via Artisan, which triggers an
  interactive `confirm()` prompt that crashes with
  `Undefined constant "STDIN"` in a Livewire (HTTP) context.
  The scan now calls the service directly, identical to how cleanup works.

## v1.0.1 - 2026-03-12

### Bug fixes

- **Renamed publish tag** `laravel-ilsawn-js` → `ilsawn-js` to match the convention Spatie uses for `ilsawn-config` and `ilsawn-views`. If you published JS assets manually, re-run:
  `php artisan vendor:publish --tag=ilsawn-js --force`
  
- **Fixed STDIN error in cleanup** — confirming unused-key deletion from the Livewire UI no longer crashes with `Undefined constant 'STDIN'`. The cleanup now calls the service directly instead of going through Artisan.
  
- **Fixed incorrect README guidance** — clarified that `lang/{locale}/breeze.json` is only loaded by the `SharesTranslations` trait (Inertia). For Blade/Livewire users, external package strings should be added to the CSV instead.
  

### What's changed

- Scan button now also removes framework duplicates in one step
- Cleanup button shows a dry-run preview modal before deleting any keys
- Missing-only toggle now shows a `missing/total` ratio badge

## v1.0.0 — 2026-03-08

### Added

- CSV-based translation management
- Livewire UI with inline editing, search, and "Missing only" filter
- `ilsawn:generate` — scan, cleanup, generate JSON files
- `ilsawn:install` — publishes config, CSV stub, Gate provider, JS adapters
- Inertia.js `SharesTranslations` trait with production caching
- JS adapters for React, Vue 3, Svelte, and Blade/Alpine
- AI auto-translation via `laravel/ai` (optional)
- Support for Laravel 11, 12, 13 and Livewire 3, 4
