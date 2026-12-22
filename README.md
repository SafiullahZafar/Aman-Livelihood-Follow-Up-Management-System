# Aman Livelihood Follow-Up Management System

**Client:** Aman Welfare Organization, Pakistan  
**Developed By:** Pixora Softtech  
**Stack:** Laravel 13, PHP 8.3+, Blade, Tailwind CSS v4, Alpine.js, Chart.js, Lucide Icons, SQLite (MySQL-ready)

A focused demonstration web application showing how Aman Welfare Organization's field officers and programme managers monitor small businesses established through welfare and women's livelihood programmes across their first three months of follow-up.

---

## Installation Requirements

- **PHP** >= 8.3 (with `pdo_sqlite`, `mbstring`, `openssl`, `fileinfo`)
- **Composer** >= 2.6
- **Node.js** >= 20 and **npm** >= 10

---

## Setup & Installation

### 1. Install PHP Dependencies
```bash
composer install
```

### 2. Install Frontend Dependencies
```bash
npm install
```

### 3. Environment Configuration
Copy `.env.example` to `.env` if not already present and generate the application key:
```bash
cp .env.example .env
php artisan key:generate
```

Default `.env` database configuration uses SQLite (`DB_CONNECTION=sqlite`).  
To protect a public demonstration with a private access password, set:
```env
DEMO_ACCESS_PASSWORD=your-secret-demo-password
```

To migrate to MySQL later, update `DB_CONNECTION=mysql` and configure `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD`.

### 4. Database Setup, Migration & Seeding
Ensure the SQLite database file exists, then run migrations and seed the fictional demonstration baseline:
```bash
php -r "file_exists('database/database.sqlite') || touch('database/database.sqlite');"
php artisan migrate:fresh --seed
```

---

## Running the Application

### Local Development
Start the Laravel server and Vite dev server:
```bash
php artisan serve
npm run dev
```

### Production Frontend Build
Compile optimized CSS and JavaScript assets into `public/build`:
```bash
npm run build
```

### Running Automated Tests
```bash
php artisan test
```

---

## Demo Login Instructions

Visit `/login` and either enter credentials or click one of the **One-Click Demonstration Access** buttons:

| Role | Name | Email | Password |
| :--- | :--- | :--- | :--- |
| **Programme Manager** | Ahmed Raza | `ahmed.raza@amanwelfare.org.pk` | `Demo@2026` |
| **Field Officer** | Ayesha Khan | `ayesha.khan@amanwelfare.org.pk` | `Demo@2026` |

> **Session Isolation:** Each visitor session receives an isolated `DemoWorkspace` cloned from the immutable baseline so modifications never affect other visitors.  
> **Fixed Demonstration Date:** `22 December 2026` is used consistently across schedules, timelines, and reports.

---

## Demonstration Walkthrough

1. **Dashboard (`/dashboard`):** Review the 3-month KPIs (PKR 50,000 initial assistance, 3 completed follow-ups, PKR 24,000 latest monthly profit), interactive financial & customer growth charts, featured business card (*Fatima Home Tailoring*), upcoming Month 4 visit, and live activity timeline.
2. **Beneficiaries & Businesses (`/beneficiaries`, `/businesses`):** Inspect **Fatima Bibi (`AWO-BEN-001`)** and **Fatima Home Tailoring (`AWO-BUS-001`)**, including the 3-month comparison table (Customers `8 -> 17 -> 29`, Net Profit `PKR 5,000 -> 13,000 -> 24,000`).
3. **Try Month 3 Follow-Up:** Click **Try Month 3 Follow-Up** on the dashboard to reopen `VIS-003`, switch to **Ayesha Khan (Field Officer)**, and walk through the 6-step mobile-first checklist (`/follow-ups/{id}/conduct`) with live Net Profit calculation, **Save Draft**, and **Fill Sample Answers**.
4. **Support Requests (`/support-requests`):** Review `REQ-001` (Pricing training) and `REQ-002` (Additional tailoring supplies), or resolve newly submitted requests as **Ahmed Raza (Programme Manager)**.
5. **Progress Reports (`/reports`):** View the management report with factual mathematical outcome summary, A4 print/PDF layout, and CSV export (`/reports/export-csv`).
6. **Reset Demo:** Use **Reset Demo** in the sidebar footer or profile menu at any time to restore your session workspace to the original 3-month baseline.
