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
2. **Dedicated Demo Page (`/demo`):**
   - Provides one-click entry as Programme Manager or Field Officer and explains the demo's fictional data and available workflows.
   - If `DEMO_ACCESS_PASSWORD` is configured, visitors must unlock the demo before using either quick-login button.
3. **Generic Demo Login (One-Click Demo Buttons):**
   - Displays **Demo Welfare** as the organization name and **Demo** as the user name across the sidebar, navigation, profile, pages, printable reports, and CSV exports.
   - Neutralizes organization-specific IDs (e.g., `AWO-BEN-001` displays as `BEN-001`) so Pixora Softtech can demonstrate the platform to multiple welfare organizations without branding leakage.
   - Enables the **Switch Demo Role** action in the sidebar and profile menu.
   - The quick Field Officer button uses the Ayesha Khan demo account. Other seeded Field Officer accounts use normal email/password login and share the organization workspace rather than an isolated generic demo workspace.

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

## Roles, Modules & Access

The application has two roles. The Programme Manager oversees the current demonstration workspace. Field Officers work with their assigned cases only. The manager can configure each Field Officer separately from **Field Officer Access** (`/officer-access`); permissions are enforced on routes and actions, not just hidden from the interface.

| Module | Programme Manager | Field Officer default access |
| :--- | :--- | :--- |
| Programmes | View, create, edit, and archive programmes | View programmes connected to assigned cases. Programme changes are manager-only. |
| Beneficiaries | View, enroll, edit, and archive any workspace beneficiary | View assigned beneficiaries. Create, edit, and archive are off by default; the manager can enable them. New beneficiaries must use a programme assigned to that officer. |
| Supported Businesses | View, register, edit, and archive any workspace business | View assigned businesses. Create, edit, and archive are off by default; the manager can enable them. Ownership checks keep changes within that officer's assigned cases. |
| Assistance Records | View, record, edit, and archive assistance | View assistance attached to assigned cases. Record, edit, and archive are off by default and can be enabled by the manager. |
| Field Follow-Up Visits | View follow-ups across the workspace. Conducting and submitting visits, and saving field drafts, are Field Officer tasks. | View assigned visits; conduct/submit visits and save drafts are enabled by default. |
| Visit Schedule | View, schedule, reschedule, and cancel visits | View assigned visits and reschedule by default. Scheduling new visits and canceling visits are off by default; the manager can change these permissions. |
| Assistance Requests | Review requests, update status, add resolution notes, and record assistance delivery | View requests for assigned cases. Updating request status is off by default and can be enabled by the manager. |
| Progress Reports | View, print/save as PDF, and export reports | View and export CSV reports by default, limited to assigned cases. The manager can control report viewing and CSV export separately. |

### Field Officer defaults and case assignment

- The initial demo data includes **10 Field Officer accounts**, each assigned **two beneficiaries and two supported businesses**. The Programme Manager can add officers and change assignments, so counts can differ after management actions.
- By default, Field Officers can view the listed modules, conduct and submit follow-ups, save drafts, reschedule visits, and view/export reports. Other write actions are off unless enabled by the manager.
- The **Field Officer Access** page shows each officer's assigned beneficiary/business counts and a separate checkbox for each supported module action. Saving an officer's settings takes effect immediately.
- Enabling a write action does not remove assignment limits: beneficiary, business, assistance, visit, request, and report operations remain scoped to that officer's assigned cases.
- Programme Managers bypass Field Officer module restrictions and manage all cases in their current workspace. Programme creation and management remain manager-only.

### Officer accounts and case assignments (Programme Manager only)

- **Officer list (`/officer-access`):** Search and filter officers by name, email, officer ID, assigned programme, and account status. The list summarizes assigned beneficiaries, businesses, completed visits, and pending visits.
- **Create an officer (`/officer-access/create`):** Add an account with a generated `AWO-OFF-###` officer ID, name, email, password, optional assigned programme, province, district, city, joining date, and active/inactive status. The officer receives the standard Field Officer permissions described above.
- **Officer profile (`/officer-access/{id}`):** Review the officer's profile, assigned cases, visit history, submitted assistance requests, and current module permissions. The edit page can update profile details or password; the manager can activate or deactivate the account. Inactive officers cannot sign in.
- **Assign or transfer a beneficiary case:** From the officer list, choose a programme, beneficiary, active Field Officer, effective date, and optional reason. The assignment/transfer is recorded. The beneficiary and active business move to the new officer, and upcoming or overdue visits move with the case; completed visits retain their original assigned officer.

---

## Implemented Pages & Workflows

- **Dedicated Demo Entry (`/demo`):** Public page for entering an isolated demonstration as Programme Manager or Field Officer, optionally protected by `DEMO_ACCESS_PASSWORD`.
- **Programme Dashboard (`/dashboard`):** Role- and permission-aware KPI cards, Livelihood Progress & Customer Growth charts, Welfare Impact summary, **Visits Due This Week**, Assistance Requests, Recent Activities, and the demo follow-up exercise.
- **Field Officer Management (`/officer-access`):** Programme Manager tools to add, search, filter, inspect, edit, activate/deactivate, and assign or transfer cases between Field Officers; individual module permissions are managed here too.
- **Programmes (`/programmes`, `/programmes/{programme}`):** Programme Managers create/edit/archive programmes; Field Officers can view programmes for their assigned cases.
- **Beneficiaries (`/beneficiaries`, `/beneficiaries/{beneficiary}`):** Programme Managers manage enrollment and records. Field Officers see their assigned beneficiaries and receive only the additional write actions enabled by the manager. Profile tabs reflect the officer's module access.
- **Supported Businesses (`/businesses`, `/businesses/{business}`):** Programme Managers manage business records. Field Officers see assigned businesses and receive only manager-enabled write actions; business profiles include progress and assistance details when those modules are available to the officer.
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
- **Workspace Isolation & Reset:** Normal organization accounts share the `organization_main` workspace. Each one-click demo session receives its own `DemoWorkspace` cloned from the immutable baseline. **Reset Demo** restores the active workspace from that baseline; resetting a normal organization workspace affects the organization users sharing it.

---

## Automated Testing

Run the PHPUnit test suite (uses an isolated in-memory/testing database configured in `phpunit.xml`):
```bash
php artisan test
```

## Known Limitations

- PDF export uses browser A4 print-to-PDF (`Print / Save PDF`) rather than a server-side PDF binary.
- Live browser viewport rendering tests were not executed via a headless browser in this environment; responsiveness was verified in the Blade/Tailwind layout structure.
