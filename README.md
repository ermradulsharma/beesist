<p align="center">
  <img src="public/images/Beesist-Logo.png" alt="Beesist Logo" width="280">
</p>

<h1 align="center">Beesist — Modular Property Management Platform</h1>

<p align="center">
  <a href="LICENSE.md"><img src="https://img.shields.io/badge/License-MIT-yellow.svg" alt="MIT License"></a>
  <img src="https://img.shields.io/badge/PHP-%5E8.2-777BB4?logo=php&logoColor=white" alt="PHP 8.2+">
  <img src="https://img.shields.io/badge/Laravel-11.x-FF2D20?logo=laravel&logoColor=white" alt="Laravel 11">
  <img src="https://img.shields.io/badge/Livewire-3.x-4E56A6?logo=livewire&logoColor=white" alt="Livewire 3">
  <img src="https://img.shields.io/badge/Architecture-Modular_Monolith-10B981" alt="Modular Monolith">
</p>

<p align="center">
  A production-ready Property Management System built on a clean <strong>Modular Monolith</strong> architecture — powering landlords, property managers, and real estate agents with an end-to-end operational suite.
</p>

---

## Table of Contents

- [Overview](#-overview)
- [Key Features](#-key-features)
- [Architecture](#-architecture)
- [User Portals & RBAC](#-user-portals--rbac)
- [Tech Stack](#-tech-stack)
- [Getting Started](#-getting-started)
- [Environment Configuration](#-environment-configuration)
- [Testing](#-testing)
- [Contributing](#-contributing)
- [Security](#-security)
- [License](#-license)

---

## 🌟 Overview

**Beesist** is a comprehensive Property Management System (PMS) designed with a **Domain-Driven, Modular** architecture. It provides a full-stack operational suite for managing properties, buildings, tenants, rental applications, and automated communications — all backed by role-based access control and a suite of third-party integrations.

---

## 🚀 Key Features

### 🏢 Property & Building Management
- **Hierarchical Structure**: Manage multi-unit buildings, standalone properties, and units.
- **Media Library**: Rich media management for property photos, floor plans, and legal documents.
- **Performance Reports**: Automated generation and delivery of property performance metrics to owners.
- **Showing Management**: Schedule, track, and follow up on property viewings with automated notifications.

### 📝 Leasing & Rental Applications
- **Custom Form Builder**: Create tailored application forms, screening questions, and agreement templates.
- **End-to-End Workflow**: Manage applicants from initial inquiry through to signed lease agreement.
- **Digital Agreements**: Streamlined Property Management Agreement (PMA) and Tenancy Agreement flows with PDF generation via DOMPDF.

### 🤖 Automated Communication
- **Lead Engagement**: Automated email sequences for lead follow-ups, inquiries, and nurturing.
- **Showing Notifications**: Automated reminders and post-showing follow-ups per agent and applicant.
- **Twilio Integration**: SMS/voice notifications for critical workflow events.

### 🌐 Multi-Portal & Subdomain Architecture
- Unique subdomain portals for managers (e.g., `manager-slug.domain.com`) to showcase listings and manage their portfolio.

### 💳 Subscription & Billing
- **Stripe (Cashier)**: Full subscription lifecycle management, plan selection, and billing portal.

### 🔐 Security & Authentication
- **Two-Factor Authentication** via `laragear/two-factor`.
- **Social Login** via Laravel Socialite (Google, etc.).
- **User Impersonation** for admin debugging via `lab404/laravel-impersonate`.
- **Password History Enforcement** — native NIST-aligned validation rules (no external package dependency).
- **Activity Logging** via `spatie/laravel-activitylog`.

---

## 🏗 Architecture

Beesist is built on a **Modular Monolith** using [`nwidart/laravel-modules`](https://nwidart.com/laravel-modules) alongside a **Domain-Driven Design (DDD)** core in `app/Domains/`.

```
beesist/
├── app/
│   ├── Domains/Auth/          # Auth domain: Models, Events, Listeners, Requests
│   ├── Helpers/Global/        # Auto-loaded global helper functions
│   └── Providers/             # Core service providers
├── Modules/
│   ├── Blog/                  # Blog & content publishing
│   ├── Cms/                   # Static pages, announcements, email templates
│   ├── FormBuilder/           # Dynamic form creation engine
│   ├── Leads/                 # Lead tracking, PMA, rental evaluations
│   ├── Property/              # Buildings, units, media, showings, reporting
│   ├── RentalApplication/     # Leasing workflow & screening
│   └── Tenant/                # Tenant accounts & tenancy agreements
├── config/
│   ├── boilerplate.php        # RBAC roles, password policy, feature flags
│   └── modules.php            # Module system configuration
└── stubs/                     # Custom generator stubs (modules, exports)
```

### Module Summary

| Module | Responsibility |
| :--- | :--- |
| **Property** | Buildings, Units, Media, Showings, Performance Reporting |
| **RentalApplication** | Leasing workflows, Screening questions, Application processing |
| **Leads** | Lead tracking, PMA forms, Rental Evaluations |
| **Tenant** | Tenant account management, Digital Tenancy Agreements |
| **FormBuilder** | Core engine for dynamic forms and submission management |
| **Cms** | Static pages, Announcements, Email Templates |
| **Blog** | Blog posts, Categories, Publishing workflows |

---

## 👥 User Portals & RBAC

Powered by [`spatie/laravel-permission`](https://spatie.be/docs/laravel-permission), the system provides dedicated, role-isolated experiences:

| Role | Access Level | Key Capabilities |
| :--- | :--- | :--- |
| **👑 Administrator** | Global | System configuration, all modules, user management, impersonation |
| **🏢 Manager** | Portfolio-wide | Property portfolio, team management, lead pipeline, reporting |
| **🏠 Owner** | Property-scoped | Property performance, financial summaries, tenant details |
| **💼 Agent** | Lead-scoped | Property showings, lead conversion, application review |
| **🔑 Tenant** | Tenant-scoped | Digital agreements, account management |

---

## 🛠 Tech Stack

| Layer | Technology |
| :--- | :--- |
| **Backend Framework** | Laravel 11.x (PHP 8.2+) |
| **Database** | MySQL / PostgreSQL (Production), SQLite (Testing) |
| **Frontend (Server)** | Livewire 3.x, Blade Components |
| **Data Tables** | Rappasoft Laravel Livewire Tables v3 |
| **Build Tool** | Laravel Mix (Webpack) + Vite (modules) |
| **Payments** | Stripe via Laravel Cashier |
| **SMS / Voice** | Twilio |
| **PDF Generation** | DomPDF (barryvdh/laravel-dompdf) |
| **File Exports** | Maatwebsite Laravel Excel |
| **Permissions** | Spatie Laravel Permission |
| **Module System** | nwidart/laravel-modules v13 |
| **2FA** | Laragear Two-Factor |
| **Social Auth** | Laravel Socialite |
| **Cache / Queue** | Redis (recommended) / Database |

---

## 🚀 Getting Started

### Prerequisites

- PHP **8.2+** with extensions: `pdo`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`
- Composer **2.x**
- Node.js **18+** & NPM / Yarn
- MySQL **8.0+** or PostgreSQL **13+**

### Installation

**1. Clone the repository**
```bash
git clone https://github.com/ermradulsharma/beesist.git
cd beesist
```

**2. Install PHP dependencies**
```bash
composer install
```

**3. Install Node dependencies & compile assets**
```bash
npm install
npm run dev
```

**4. Configure environment**
```bash
cp .env.example .env
php artisan key:generate
```

**5. Run database migrations & seeders**
```bash
php artisan migrate --seed
```

**6. Link storage & publish assets**
```bash
php artisan storage:link
php artisan vendor:publish --tag=laravel-assets --force
```

**7. Start the development server**
```bash
php artisan serve
```

---

## ⚙ Environment Configuration

Copy `.env.example` to `.env` and fill in the required values:

```ini
# Application
APP_NAME=Beesist
APP_URL=http://localhost
APP_ENV=local

# Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=beesist
DB_USERNAME=root
DB_PASSWORD=

# Stripe (Cashier)
STRIPE_KEY=pk_test_...
STRIPE_SECRET=sk_test_...

# Twilio
TWILIO_SID=AC...
TWILIO_TOKEN=...
TWILIO_FROM=+1...

# Mail
MAIL_MAILER=smtp
MAIL_HOST=mailpit
MAIL_PORT=1025
MAIL_FROM_ADDRESS=hello@beesist.com

# Feature Flags
ENABLE_REGISTRATION=true
ADMIN_REQUIRES_2FA=true
PASSWORD_EXPIRES_DAYS=180
PASSWORD_HISTORY=3
```

---

## 🧪 Testing

The project uses **PHPUnit** with both Feature and Unit test suites.

```bash
# Run all tests
php artisan test

# Run with coverage report
php artisan test --coverage

# Run a specific test suite
php artisan test --testsuite=Feature

# Run a specific test file
php artisan test tests/Feature/Auth/LoginTest.php
```

> **Note**: Ensure `pdo_sqlite` is enabled in your `php.ini` for the in-memory SQLite test database.

---

## 🤝 Contributing

We welcome contributions! Please read our [CONTRIBUTING.md](CONTRIBUTING.md) guide to understand our development workflow, coding standards, and pull request process.

---

## 🔐 Security

If you discover a security vulnerability, please review our [SECURITY.md](SECURITY.md) policy and report it responsibly. **Do not open public GitHub issues for security vulnerabilities.**

---

## 📄 License

Beesist is open-sourced software licensed under the [MIT License](LICENSE.md).

Copyright © 2026 Beesist. All rights reserved.
