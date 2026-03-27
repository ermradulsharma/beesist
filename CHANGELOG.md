# Changelog

All notable changes to **Beesist** are documented here.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

---

## [Unreleased]

### Planned
- Blog module: full CRUD, categories, tags, and SEO metadata.
- Tenant self-service portal for maintenance requests.
- Property analytics dashboard with chart.js integration.
- Webhook support for Stripe subscription events.

---

## [2.0.0] - 2026-03-27

### Breaking Changes
- **Laravel 11 Migration**: Upgraded framework from Laravel 10 to Laravel 11.x (PHP 8.2+ required).
- **Livewire 3**: Downgraded Livewire to v3.x for stable compatibility with `rappasoft/laravel-livewire-tables` and `mhmiton/laravel-modules-livewire`.
- **Removed**: `langleyfoxall/laravel-nist-password-rules` package — incompatible with Laravel 11.

### Added
- Native NIST-aligned password validation via a custom `changePassword()` global helper in `app/Helpers/Global/GeneralHelper.php`.
- `Blog` module scaffolded and registered in `modules_statuses.json`.
- `config/modules.php` updated for `nwidart/laravel-modules` v13 command class structure.
- Comprehensive `.gitignore` rewritten to Laravel 11 community standard.
- `SECURITY.md` added for responsible vulnerability disclosure.
- `CONTRIBUTING.md` expanded with module development and coding standards.
- `.github/ISSUE_TEMPLATE/` added with `bug_report.md` and `feature_request.md`.

### Fixed
- `Artisan` bootstrap failure: `Target class [Nwidart\Modules\Commands\CommandMakeCommand] does not exist` — resolved by rewriting `config/modules.php` to use `ConsoleServiceProvider::defaultCommands()`.
- `Call to undefined method Password::macro()` in `AppServiceProvider` — macro removed; validation delegated to the new helper.
- `UpdatePasswordRequest`, `UpdateUserPasswordRequest`, and `ResetPasswordController` all updated to use `changePassword()` helper instead of the removed NIST facade.
- `composer.json` dependency conflicts resolved for a clean `composer update`.

### Changed
- `nwidart/laravel-modules` upgraded to `^13.0`.
- `arcanedev/log-viewer` upgraded to `^11.0`.
- `mhmiton/laravel-modules-livewire` downgraded to `^5.2` (Livewire 3 compatible).
- `rappasoft/laravel-livewire-tables` downgraded from `^4.0` (unreleased) to `^3.0` (v3.7.3).
- `composer.json` rewritten to industry standards with clean PSR-4 autoloading for `Modules/` namespace.

---

## [1.0.0] - 2026-01-21

### Added
- Initial production-ready release of the Beesist platform.
- Professional documentation suite: `README.md`, `CONTRIBUTING.md`, `LICENSE.md`, `CHANGELOG.md`.
- Core domain models: `Notification`, `QuoteRequests`.
- Mailables for full property management workflows: `GetQuoteNotification`, `ShowingNotification`, `PmaNotification`.
- Multi-role RBAC system: Administrator, Manager, Owner, Agent, Tenant.
- Two-Factor Authentication via `laragear/two-factor`.
- Social login via Laravel Socialite.
- User impersonation via `lab404/laravel-impersonate`.
- Stripe subscription management via Laravel Cashier.
- Twilio SMS/voice integration for workflow notifications.
- PDF generation for PMA and Tenancy Agreements via DomPDF.
- Activity logging via Spatie Laravel Activitylog.

### Fixed
- Module architecture: Flattened command namespaces in `config/modules.php` to align with `nwidart/laravel-modules` v10.
- Security: Moved hardcoded Stripe and Twilio secrets to environment variables.
- Console Commands: Resolved namespace imports and logic errors in 11+ artisan commands.
- Dependencies: Relaxed version constraints for `barryvdh/laravel-ide-helper`.

### Changed
- Re-initialized Git history for a clean, production-ready repository.

---

[Unreleased]: https://github.com/ermradulsharma/beesist/compare/v2.0.0...HEAD
[2.0.0]: https://github.com/ermradulsharma/beesist/compare/v1.0.0...v2.0.0
[1.0.0]: https://github.com/ermradulsharma/beesist/releases/tag/v1.0.0
