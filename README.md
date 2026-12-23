# Aman Livelihood Follow-Up Management System

**Client:** Aman Welfare Organization, Pakistan  
**Developed By:** Pixora Softtech  
**Technology Stack:** PHP 8.3+, Laravel 13, Blade Templates, Tailwind CSS 4, Alpine.js, Chart.js, Lucide Icons, Vite, SQLite / MySQL

A focused livelihood monitoring and field follow-up platform enabling welfare organizations to track small businesses established through livelihood programmes, record monthly operational and financial progress, conduct structured welfare impact assessments, and coordinate assistance requests.

---

## Installation & Database Configuration

### 1. Install Dependencies
```bash
composer install
npm install
```

### 2. Environment Configuration
Copy `.env.example` to `.env` if needed and generate the application key:
```bash
cp .env.example .env
php artisan key:generate
```

Default `.env` uses SQLite (`DB_CONNECTION=sqlite`). To use MySQL, update `DB_CONNECTION=mysql` and configure `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD`.

To protect a public demonstration with a private access gate, set:
```env
DEMO_ACCESS_PASSWORD=your-secret-demo-password
```

### 3. Database Migration & Seeding
Run additive migrations without destroying existing data:
```bash
php artisan migrate
```
For a fresh environment:
```bash
php -r "file_exists('database/database.sqlite') || touch('database/database.sqlite');"
php artisan migrate --seed
```

### 4. Build Assets & Run Locally
```bash
npm run build
php artisan serve
```

---

## Login & Organization Branding Behaviour

The application intentionally supports two distinct login experiences via `App\Services\BrandingService`:

1. **Normal Login (Email & Password):**
   - Displays **Aman Welfare Organization** and **Livelihood Follow-Up Management System**.
   - Displays the authenticated user's configured name (`Ahmed Raza` or `Ayesha Khan`) and email address.
2. **Generic Demo Login (One-Click Demo Buttons):**
   - Displays **Demo Welfare** as the organization name and **Demo** as the user name across the sidebar, navigation, profile, pages, printable reports, and CSV exports.
   - Neutralizes organization-specific IDs (e.g., `AWO-BEN-001` displays as `BEN-001`) so Pixora Softtech can demonstrate the platform to multiple welfare organizations without branding leakage.
   - Enables the **Switch Demo Role** action in the sidebar and profile menu.

| Role | Email | Password |
| :--- | :--- | :--- |
| **Programme Manager** | `ahmed.raza@amanwelfare.org.pk` | `Demo@2026` |
| **Field Officers (10 accounts)** | See the Field Officer account list below | `Demo@2026` |

Field Officer demo accounts:

| Name | Email |
| :--- | :--- |
| Ayesha Khan | `ayesha.khan@amanwelfare.org.pk` |
| Sana Iqbal | `sana.iqbal@amanwelfare.org.pk` |
| Noor Fatima | `noor.fatima@amanwelfare.org.pk` |
| Maryam Ali | `maryam.ali@amanwelfare.org.pk` |
| Hina Shah | `hina.shah@amanwelfare.org.pk` |
| Rabia Yousaf | `rabia.yousaf@amanwelfare.org.pk` |
| Zainab Raza | `zainab.raza@amanwelfare.org.pk` |
| Mehwish Akhtar | `mehwish.akhtar@amanwelfare.org.pk` |
| Nadia Bibi | `nadia.bibi@amanwelfare.org.pk` |
| Saira Malik | `saira.malik@amanwelfare.org.pk` |

---

## User Permissions

- **Programme Manager:** Full access to all existing modules and actions. The **Field Officer Access** page (`/officer-access`) lists all ten officers, the number of beneficiaries and businesses assigned to each, and a per-officer module/action permission matrix.
- **Field Officers:** Each officer is assigned two beneficiary/business cases. Access to view, create, edit, archive, visit scheduling, support-request status changes, and report export is controlled per officer by the Programme Manager. New officers default to viewing existing modules, conducting visits and saving drafts, rescheduling visits, and viewing/exporting progress reports; creating or archiving records and canceling visits are off by default. Routes, ownership checks, and report queries enforce the selected access and assigned-case scope.
- **Progress reports:** Available to Field Officers by default and limited to their assigned beneficiaries and businesses. The Programme Manager can turn report viewing and CSV export on or off separately for each officer.

---

## Implemented Pages & Workflows

- **Programme Dashboard (`/dashboard`):** 8 live KPI cards, Livelihood Progress & Customer Growth charts, Welfare Impact summary derived from recorded assessments, **Visits Due This Week**, Outstanding Assistance Requests, Recent Activities, and **Try Month 3 Follow-Up**.
- **Programmes (`/programmes`, `/programmes/{programme}`):** Full programme management with create/edit/archive, statistics, beneficiary list, supported businesses, and programme progress.
- **Beneficiaries (`/beneficiaries`, `/beneficiaries/{beneficiary}`):** Full enrollment, editing, archiving, pagination, and an 8-tab profile (Overview, Personal, Programme, Assistance History, Supported Business, Field Follow-Ups, Assistance Requests, Livelihood Progress).
- **Supported Businesses (`/businesses`, `/businesses/{business}`):** Full registration, editing, archiving, itemized assistance totals, 3-month comparison & welfare impact table, and timeline.
- **Field Follow-Ups (`/follow-ups`, `/follow-ups/{id}/conduct`, `/follow-ups/{id}`):** 7-step mobile-first checklist including **Livelihood & Welfare Impact**, live Net Business Income calculation, **Save Draft** / **Continue Draft**, **Fill Sample Answers**, and transactional submission.
- **Visit Schedule (`/visit-schedule`):** Today, This Week (Mon–Sun), Upcoming, Overdue, Completed, and All Visits tabs in List and Calendar views (fixed demo date `22 December 2026`, `Asia/Karachi`), plus Schedule, Reschedule, and Cancel actions.
- **Assistance Requests (`/support-requests`):** Review, update status, record mandatory resolution notes, and optionally record assistance delivery without duplicate entries.
- **Programme Impact Reports (`/reports`, `/reports/export-csv`):** 11-section management report with filters, factual mathematical summary, A4 Print / Save PDF layout, and CSV export.

---

## Fictional Demonstration Data & Financial Rules

- **Initial Assistance (PKR 50,000 itemized):** Sewing Machine (PKR 35,000), Basic Tailoring Equipment (PKR 5,000), Initial Fabric & Materials (PKR 7,000), Introductory Business Training (PKR 3,000). Unknown values display as `"Value not recorded"` instead of `0`.
- **Expanded field dataset:** 20 fictional beneficiary/business cases are distributed evenly across the 10 Field Officer accounts (two cases each), with follow-up histories, monthly progress values, assistance records, scheduled visits, and assistance requests. The manager can identify assignment ownership on the Field Officer Access, Beneficiaries, and Supported Businesses pages.
- **3-Month Financial Progression:**
  - Month 1: 8 customers | Revenue PKR 12,000 | Expenses PKR 7,000 | Net Business Income PKR 5,000
  - Month 2: 17 customers | Revenue PKR 25,000 | Expenses PKR 12,000 | Net Business Income PKR 13,000
  - Month 3: 29 customers | Revenue PKR 42,000 | Expenses PKR 18,000 | Net Business Income PKR 24,000
- **Totals:** Revenue PKR 79,000 | Expenses PKR 37,000 | Net Business Income PKR 42,000 | Average Monthly Income PKR 14,000 | Income Growth 380% | Customer Growth 262.5%.
- **Workspace Isolation & Reset:** Each visitor session receives an isolated `DemoWorkspace` cloned from the immutable baseline. **Reset Demo** restores only the current session's workspace.

---

## Automated Testing

Run the PHPUnit test suite (uses an isolated in-memory/testing database configured in `phpunit.xml`):
```bash
php artisan test
```

## Known Limitations

- PDF export uses browser A4 print-to-PDF (`Print / Save PDF`) rather than a server-side PDF binary.
- Live browser viewport rendering tests were not executed via a headless browser in this environment; responsiveness was verified in the Blade/Tailwind layout structure.
