# ERP Project AI Context

This is a Laravel-based Construction ERP system. The AI must understand the architecture, conventions, and flow before generating any code or suggestions.

---

## 1. Project Architecture

This ERP follows a modular Laravel structure. Business logic lives in module services under `app/Modules/<Domain>/Services`, not in controllers.

- Controllers: `app/Http/Controllers/Backend`
- Models: `app/Models`
- Module services / DTOs / filters: `app/Modules/<Domain>/...`
- Repositories: `app/Repositories` (extend `Abedin\Maker\Repositories\Repository`)
- Enums: `app/Enums`
- DataTables (yajra): `app/DataTables`
- Views (Blade): `resources/views/admin`
- Console commands: `app/Console/Commands` (scheduled in `routes/console.php`)

Controllers are thin. Services/actions contain business logic.

---

## 2. Request Flow Pattern

Route → Controller (thin) → Module Service → Repository/Model → Database

---

## 3. ERP Domain Modules

Core: Dashboard, Site & Project, Progress Reporting, Document/Image Management, Inventory,
Purchase & Reorder, Material Issuance (two-stage approval), Site-to-Site Material Transfer,
Attendance, Occupancy, Equipment (+ Movement, Maintenance), RBAC, Print/Signature/Archive,
Reporting & Analytics.

### New scope modules (Subcontractor / Labour / Tax)

- **Subcontractor Management** (`app/Modules/Subcontractors`): subcontractor master (KRA PIN,
  ID/passport, VAT flag), work-order contracts (value, retention %, withholding %, advance,
  end date → auto `retention_release_date = end_date + 90 days`), and **Interim Payment
  Certificates (IPC)**. IPC formula (`PaymentCertificateService`):
  `gross(this period) = (work% × contract value) − previous work value − retention − advance recovery`,
  then `net = gross − withholding (3%)`; VAT recorded when the subcontractor is VAT-registered.
  Certificate workflow: draft → submitted → approved → paid (retention ledger entry created on
  approve). Statement view + `subcontractors:release-retention` command auto-releases retention
  when the due date passes (scheduled daily in `routes/console.php`).
- **Casual Labour & Weekly Payroll** (`app/Modules/Labour`): labourer master (ID no, KRA PIN,
  skilled/unskilled, manual daily rate), daily attendance, and **Saturday→Friday** weekly
  payroll where `wage = days present × daily rate` (flat, no OT). Payroll can be exported to
  CSV/XLSX via `LabourWeeklyPayrollExport` — the column map lives in one place
  (`LabourWeeklyPayrollExport::columns()`); update it when the client's payment-system sample
  CSV arrives.
- **VAT / Tax Receipt**: VAT (rate in `config('construction.tax.vat_rate')`, default 16%) is
  recorded on payment certificates. An on-demand `tax_receipt` printable is available for
  VAT-registered subcontractors. No eTIMS/ESD integration — fiscalisation is handled manually.
- **Accounting seam** (`app/Modules/Common/Accounting`): `PostsToLedger` interface +
  no-op `LedgerPoster` so a future QuickBooks/Xero adapter can be added without touching the
  domain modules.

Business defaults for the above live in `config/construction.php` (`tax`, `subcontractor`, `labour`).

---

## 4. Approval System Rules

- Critical transactions go through approval steps (generic `ApprovalWorkflow`/`ApprovalRequest`
  engine, or explicit status fields for simpler flows).
- Typical statuses: draft, submitted, in_progress, approved, rejected, returned, cancelled.
- Approval logic must be reusable.

---

## 5. Database Conventions

- `foreignIdFor` where possible; snake_case columns.
- `$table->money(col, 18, 2)` and `$table->quantity(...)` Blueprint macros (see `CommonServiceProvider`).
- Soft deletes where required; pivot tables for many-to-many.
- Document numbers via `DocumentNumberService::next($type, scope: ..., prefix: ...)`.

---

## 6. Coding Rules

- No business logic in controllers; use module services.
- Keep methods small and reusable; prefer Eloquent relationships over raw queries.
- Every backend route name maps to a permission `admin.<group>.<action>` defined in
  `config/acl.php` (per role) and seeded by `RolesAndPermissionsSeeder`. `.create`/`.edit`
  auto-map to `.store`/`.update` in `CheckPermission`; other actions (show, submit, approve,
  print, export, finalize, …) need explicit entries.

---

## 7. AI Behavior Rules

- Trace the full request flow before answering; respect existing structure.
- Do not assume missing models/services; verify first.
- Avoid rewriting the system unless requested.

---

## 8. Debugging Strategy

1. Check route → 2. controller → 3. service/action → 4. model relationships → 5. DB constraints.

---

## 9. Naming Conventions

- Services: `SomethingService`; Controllers: `SomethingController`; Models: singular PascalCase;
  Enums: string-backed with a static `options()` map.

---

## 10. Priority Rules

- Maintain data integrity above all; keep ERP workflows auditable (spatie/activitylog).
- Avoid duplicate approval logic; enforce role-based access everywhere.
