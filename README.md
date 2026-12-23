# Aman Livelihood Follow-Up Management System

**Organization:** Aman Welfare Organization, Pakistan
**Developed by:** Pixora Softtech
**Purpose:** Demonstration application for managing field follow-ups and tracking the progress of livelihoods businesses.

This Laravel application demonstrates a typical workflow for programme managers and field officers: register a beneficiary and their business, record assistance, complete regular field visits, track support requests, and review business performance over time. The included records are fictional demo data.

## Technology

- PHP 8.3+
- Laravel 13
- Blade templates
- Tailwind CSS 4 and Vite
- Alpine.js
- Chart.js
- Lucide icons
- SQLite by default; the Laravel database configuration can also be set up for MySQL

## Setup

Install PHP dependencies and frontend packages:

```powershell
composer install
npm install
```

Create the environment file if it does not exist, generate the application key, and prepare the default SQLite database:

```powershell
Copy-Item .env.example .env
php artisan key:generate
php -r "file_exists('database/database.sqlite') || touch('database/database.sqlite');"
```

If `.env` already exists, keep it and skip `Copy-Item`. The default database connection is SQLite. Run the migrations and seed the demo baseline:

```powershell
php artisan migrate --seed
```

Build frontend assets and start the application:

```powershell
npm run build
php artisan serve
```

Open the URL printed by `php artisan serve` (normally `http://127.0.0.1:8000`).

For frontend development with hot reload, run `npm run dev` in a second terminal instead of using the production build.

### Resetting the database

To erase and recreate the entire database for a fresh local demo, run:

```powershell
php artisan migrate:fresh --seed
```

**Warning:** `migrate:fresh` drops every table in the configured database. Do not use it if the database contains data you need.

## Demo sign-in

Use either the email and password form on `/login` or the two **Explore the demo** quick-login buttons.

| Role | Account name | Email | Password |
| --- | --- | --- | --- |
| Programme Manager | Ahmed Raza | `ahmed.raza@amanwelfare.org.pk` | `Demo@2026` |
| Field Officer | Ayesha Khan | `ayesha.khan@amanwelfare.org.pk` | `Demo@2026` |

Quick login displays the name **Demo** inside the application; standard email-and-password login displays the account's real demo profile name. The login and password-reset pages use the organization name **Aman Welfare Organization**. The app displays **Demo Welfare** for quick-login demo sessions.

An optional gate can protect the public demo shortcuts. Set `DEMO_ACCESS_PASSWORD` in `.env` to enable it. Leave it empty to disable the gate.

Password reset uses Laravel's password broker. With the default `MAIL_MAILER=log`, reset messages are written to `storage/logs/laravel.log`, rather than sent to an inbox. Configure a real mail transport in `.env` to deliver reset emails.

## Pages and workflows

The root path `/` redirects signed-out visitors to the login page and signed-in visitors to the dashboard. Authenticated application pages require sign-in.

| Page | Route | What it is for |
| --- | --- | --- |
| Sign in and demo access | `/login` | Authenticate with an account or enter the demonstration using a Programme Manager or Field Officer quick-login button. An optional demo access gate can be enabled with `DEMO_ACCESS_PASSWORD`. |
| Forgot password | `/forgot-password` | Request a password-reset link for an account email. The response is generic and does not reveal whether the address is registered. |
| Reset password | `/reset-password/{token}` | Set a new password using a valid reset token received by email. |
| Dashboard | `/dashboard` | Review key programme indicators, financial and customer-growth charts, the featured business, recent activity, and upcoming visits. |
| Beneficiary list | `/beneficiaries` | Search and filter beneficiaries by city, programme, business category, and status; open a beneficiary profile. Field Officers see beneficiaries assigned to them. |
| Beneficiary profile | `/beneficiaries/{beneficiary}` | Review a beneficiary's personal and assistance information, linked business, and follow-up timeline. |
| Business list | `/businesses` | Review business summary counts and filter the businesses in the current demo workspace. |
| Business profile | `/businesses/{business}` | Review business details, monthly financial and customer comparisons, development timeline, next agreed action, and support history. |
| Follow-up visit list | `/follow-ups` | Search and filter visits by beneficiary, business, officer, status, month, and date. Field Officers see visits assigned to them. |
| Follow-up visit details | `/follow-ups/{followUpVisit}` | Review a visit, previous action outcome, operational checklist, financial results, challenges, support requests, and next actions. |
| Conduct a follow-up | `/follow-ups/{followUpVisit}/conduct` | Complete the six-step field assessment for an eligible scheduled visit. Drafts can be saved; submission records the visit and updates business results. |
| Visit schedule | `/visit-schedule` | Review upcoming, overdue, and completed visits, and reschedule eligible visits. |
| Support requests | `/support-requests` | Review support needs raised during visits and their status. Programme Managers can update request status and resolution notes. |
| Progress report | `/reports` | Programme Manager report of financial results, visit comparisons, support outcomes, business outcomes, and next actions. |
| CSV report export | `/reports/export-csv` | Download the completed follow-up results as a CSV file. Available to Programme Managers. |

The signed-in profile menu also lets demo users switch between the two role perspectives and reset their own demo workspace. The Dashboard's **Try Month 3 Follow-Up** action reopens the third visit in the current workspace for practicing the field workflow.

### Role access

- **Programme Manager:** Can access all programme data and the progress report, switch to the Field Officer perspective, and update support request statuses.
- **Field Officer:** Works with assigned beneficiaries and visits, records follow-ups, and can review programme data allowed by their role. Programme Manager reports and support-status changes are restricted.
- **Demo perspective switching:** The quick-login experience can switch between both roles without changing the saved account profile names.

## Seeded demo data

`DatabaseSeeder` invokes `BaselineDemoSeeder`. The baseline contains the following fictional records:

| Record type | Seeded content |
| --- | --- |
| Demo accounts | Ahmed Raza (Programme Manager) and Ayesha Khan (Field Officer). |
| Programme | One active programme, `AWO-PRG-001`: **Women's Sustainable Livelihood Programme**. |
| Beneficiary | Fatima Bibi (`AWO-BEN-001`), an active participant from Multan, Punjab, with tailoring skills. |
| Business | Fatima Home Tailoring (`AWO-BUS-001`), a home-based tailoring business in Multan. It received PKR 50,000 in initial assistance and is stable in the baseline. |
| Assistance | One record of equipment, supplies, and introductory business training, valued at PKR 50,000. |
| Follow-up visits | Three completed monthly assessments (`VIS-001` to `VIS-003`) and one scheduled Month 4 visit (`VIS-004`) for 22 January 2027. |
| Support requests | `REQ-001` for pricing and financial-management training, and `REQ-002` for additional tailoring supplies. Both are resolved in the baseline. |
| Activity timeline | Nine baseline events, including the initial assistance, visits, support requests and resolutions, and the next scheduled visit. |

### Three-month business results

| Follow-up | Customers | Revenue | Expenses | Net profit | Business status |
| --- | ---: | ---: | ---: | ---: | --- |
| Month 1 (`VIS-001`) | 8 | PKR 12,000 | PKR 7,000 | PKR 5,000 | Needs Support |
| Month 2 (`VIS-002`) | 17 | PKR 25,000 | PKR 12,000 | PKR 13,000 | Improving |
| Month 3 (`VIS-003`) | 29 | PKR 42,000 | PKR 18,000 | PKR 24,000 | Stable |

Across the three completed months, the report totals are PKR 79,000 revenue, PKR 37,000 expenses, and PKR 42,000 net profit. The demonstration uses a fixed date of **22 December 2026** so that dates, schedules, and overdue calculations stay consistent.

### What the seeded data demonstrates

- The Dashboard presents the seeded beneficiary, business, assistance, completed visits, financial progression, and next scheduled visit.
- Beneficiary and business pages connect the participant to her business, initial support, visits, and business outcomes.
- Follow-up and schedule pages demonstrate completed assessments alongside the scheduled Month 4 visit.
- The two resolved support requests show how the business received training and additional supplies as its needs changed.
- The report summarizes the same monthly figures and exports completed visit data to CSV.

## Demo data isolation and reset

The seeded baseline is the source for new demo sessions. Each browser session receives its own workspace copied from that baseline, so changes made while exploring do not alter another session's workspace. **Reset Demo** restores the current session's workspace to the original seeded records.

The database seeder recreates the baseline workspace. Existing custom changes to the baseline are not preserved when that seeder is run; session workspaces are separate copies.

## Useful commands

```powershell
php artisan migrate --seed
php artisan test
npm run dev
npm run build
php artisan route:list
```

## Main project locations

| Path | Contents |
| --- | --- |
| `app/Http/Controllers/` | Authentication, dashboard, beneficiary, business, visit, schedule, support, report, and demo-control handlers. |
| `app/Models/` | Eloquent models for users, demo workspaces, programmes, beneficiaries, businesses, visits, assistance, support requests, and activity logs. |
| `database/migrations/` | Application database schema. |
| `database/seeders/BaselineDemoSeeder.php` | Fictional baseline accounts and livelihood programme dataset. |
| `resources/views/pages/` | Authentication and application page templates. |
| `resources/views/components/` | Shared layouts, KPI cards, badges, and reusable UI components. |
| `routes/web.php` | Web routes and role-protected endpoints. |
| `tests/Feature/` | Feature tests for authentication, password resets, demo workspaces, and livelihood workflows. |
