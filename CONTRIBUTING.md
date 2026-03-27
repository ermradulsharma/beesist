# Contributing to Beesist

Thank you for your interest in contributing to Beesist! This document covers our development workflow, architectural conventions, coding standards, and the pull request process.

---

## Table of Contents

- [Code of Conduct](#code-of-conduct)
- [Architecture Overview](#-architecture-overview)
- [Development Setup](#-development-setup)
- [Working with Modules](#-working-with-modules)
- [Branching Strategy](#-branching-strategy)
- [Coding Standards](#-coding-standards)
- [Testing Requirements](#-testing-requirements)
- [Pull Request Process](#-pull-request-process)
- [Bug Reports](#-bug-reports)
- [Feature Requests](#-feature-requests)

---

## Code of Conduct

All contributors are expected to maintain a respectful and professional environment. Harassment, discrimination, and abusive behaviour will not be tolerated.

---

## 🏗 Architecture Overview

Beesist uses a **Modular Monolith** architecture with two distinct layers:

1. **`app/Domains/`** — Core, cross-cutting domains (Auth, etc.) that don't belong to any single business module.
2. **`Modules/`** — Independent business capability modules managed by `nwidart/laravel-modules`.

> **Rule**: Business logic belongs in a module. Infrastructure/cross-cutting concerns belong in `app/Domains/` or `app/`.

---

## 🛠 Development Setup

```bash
# 1. Fork & clone
git clone https://github.com/ermradulsharma/beesist.git
cd beesist

# 2. Install dependencies
composer install
npm install

# 3. Configure environment
cp .env.example .env
php artisan key:generate

# 4. Run migrations
php artisan migrate --seed

# 5. Compile assets & serve
npm run dev
php artisan serve
```

---

## 📦 Working with Modules

### Creating New Module Components

Always use artisan generators to maintain consistency:

```bash
# Generate a controller in a module
php artisan module:make-controller ListingsController Property

# Generate a model
php artisan module:make-model Listing Property

# Generate a migration
php artisan module:make-migration create_listings_table Property

# Generate a Livewire component (via mhmiton bridge)
php artisan module:make-livewire PropertyCard Property

# Generate a request
php artisan module:make-request StoreListingRequest Property

# Generate a seeder
php artisan module:make-seeder ListingSeeder Property
```

### Module Communication Rules

| Scenario | Approach |
| :--- | :--- |
| Module A needs data from Module B | Use a **Service Class** with a defined interface |
| Module A reacts to Module B's action | Use **Laravel Events** — fire in B, listen in A |
| Shared utility logic | Place in `app/Helpers/Global/` or `app/Services/` |
| Avoid | Directly instantiating models from another module's namespace |

### Module-Level `composer.json`

Each module has its own `composer.json`. If your module introduces new Composer dependencies, add them there — the `wikimedia/composer-merge-plugin` will merge them into the root.

---

## 🌿 Branching Strategy

| Branch | Purpose |
| :--- | :--- |
| `main` | Production-ready, protected. Merges via PR only. |
| `develop` | Integration branch for completed features. |
| `feature/your-feature` | New features — branch from `develop`. |
| `fix/issue-description` | Bug fixes — branch from `develop` (or `main` for hotfixes). |
| `hotfix/critical-fix` | Emergency production fixes — branch from `main`. |

**Naming convention**: `feature/property-media-library`, `fix/tenant-login-redirect`, `hotfix/stripe-webhook-signature`

---

## 🧑‍💻 Coding Standards

### PHP

- Strictly follow **PSR-12** coding standard.
- Use **strict typing** (`declare(strict_types=1)`) in all PHP files.
- All class methods must have **return type declarations**.
- All function parameters must be **type-hinted**.
- Prefer **readonly properties** for value objects and DTOs.

### Linting

```bash
# Auto-fix PHP style violations
vendor/bin/pint

# Or with PHP-CS-Fixer
vendor/bin/php-cs-fixer fix
```

### Laravel Conventions

- **FormRequests** for all HTTP input validation — no inline `$request->validate()` in controllers.
- **Service Classes** for complex business logic — keep controllers thin.
- **Events & Listeners** for side effects (emails, notifications, logging).
- **Blade Components** for reusable UI — avoid duplicating markup.
- **Livewire Components** must follow single-responsibility — one concern per component.

### Naming

| Type | Convention | Example |
| :--- | :--- | :--- |
| Classes | PascalCase | `PropertyShowingService` |
| Methods | camelCase | `scheduleShowing()` |
| Variables | camelCase | `$propertyCount` |
| DB columns | snake_case | `last_login_at` |
| Routes | kebab-case | `property-showings.index` |
| Blade views | kebab-case | `show-property.blade.php` |

---

## 🧪 Testing Requirements

All pull requests **must** include appropriate tests.

### Test Structure

```
tests/
├── Feature/               # HTTP request/response, DB integration
│   └── Auth/
└── Unit/                  # Pure logic, no DB or HTTP
    └── Helpers/

Modules/
└── Property/
    └── Tests/
        ├── Feature/       # Module-level feature tests
        └── Unit/          # Module-level unit tests
```

### Running Tests

```bash
# Run full suite
php artisan test

# Run with coverage
php artisan test --coverage --min=70

# Run a specific module's tests
php artisan test --filter=Property

# Run a specific file
php artisan test tests/Feature/Auth/LoginTest.php
```

### Test Requirements Per PR Type

| Change Type | Required Tests |
| :--- | :--- |
| New feature / endpoint | Feature test covering happy path + validation |
| Bug fix | Regression test that would have caught the bug |
| New helper / utility | Unit test covering all edge cases |
| Refactor | Existing tests must still pass; no new tests required |

---

## 🔀 Pull Request Process

1. **Branch** from `develop` (`git checkout -b feature/my-feature develop`).
2. **Implement** your change following the standards above.
3. **Write tests** — see requirements above.
4. **Run the full test suite** locally (`php artisan test`).
5. **Lint your code** (`vendor/bin/pint`).
6. **Update documentation** if your change affects behaviour described in `README.md`, `CHANGELOG.md`, or inline docblocks.
7. **Open a Pull Request** against `develop` using the PR template.
8. **Respond to review comments** — all review discussions must be resolved before merge.

PRs failing tests or linting checks will not be merged.

---

## 🐞 Bug Reports

Use the **Bug Report** issue template. Please include:

- A clear, concise title.
- Steps to reproduce reliably.
- Expected vs. actual behaviour.
- Your environment: PHP version, OS, Laravel version, browser (if frontend).
- Relevant log output from `storage/logs/laravel.log`.

---

## 💡 Feature Requests

Use the **Feature Request** issue template. Please describe:

- The problem you're trying to solve.
- Your proposed solution or approach.
- Which module(s) would be affected.
- Any alternative solutions you've considered.

---

We appreciate every contribution — from typo fixes to major features. Thank you for helping make Beesist better! 🐝
