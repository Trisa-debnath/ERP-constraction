# CapitalIcon Construction ERP — Delivery Report (New Feedback)

This report maps **each item of your feedback** to what has been built and **where to find it** in the system, so you can review and suggest adjustments.

- **Access URL:** `http://127.0.0.1:8000` (replace with your live domain)
- **Login:** `root@yoola.com` / `secret`
- Sample/demo data is already loaded for review.

> Paths below are relative to the access URL. Example: `subcontractors/subcontractors` → `http://127.0.0.1:8000/subcontractors/subcontractors`.
> In the app, most items are reachable from the left sidebar under **Workforce** and **Reporting**.

---

## 1. Subcontractors Management ✅

> Your feedback: *"Subcontractor's agreement, Name, Contact, Agreed quote, KRA PIN, ID/Passport No … paid per work percentage done less retention of 10%, withholding taxes, advances … payments made every week."*

| What you asked | Delivered | Menu / Route |
|---|---|---|
| Subcontractor register — Name, Contact, **KRA PIN**, ID/Passport, agreement file | Subcontractor master (individual/company, VAT flag, agreement attachment) | Workforce → Subcontractors → `subcontractors/subcontractors` |
| Agreed quote / work order | Contracts (contract value, scope, start/end date) | `subcontractors/contracts` |
| Payment on **% work done − previous payments − 3% withholding − advance − retention** | Interim Payment Certificate (auto-calculated) | `subcontractors/certificates` |
| **10% retention**, released 90 days after contract | Retention held per certificate + auto-release 90 days after contract end | Inside each certificate + `subcontractors/statements` |
| Advance payment & recovery | Tracked and deducted on certificates | On the contract + certificate |
| **Weekly payment** record | Payment certificate workflow: draft → submit → approve → paid | `subcontractors/certificates` |
| Printed / signed payment record | Print certificate (PDF) | Certificate page → **Print** |
| VAT / tax receipt | VAT recorded; on-demand **Tax Receipt** (VAT-registered subcontractors) | Certificate page → **Tax Receipt** |
| Payment export to your payment system | **Export CSV / Excel** of subcontractor payments | `subcontractors/certificates/export` (button on the list) |
| Account statement per subcontractor | Certified / paid / retained / withheld / outstanding | `subcontractors/statements` |

---

## 2. Labour at Site ✅

> Your feedback: *"Skilled and Unskilled casual workers paid a daily rate, all payments end of week (Saturday to Friday), Friday attendance accumulated, paid Saturday. Daily attendance — Name, Designation, ID No, Contact, Rate, KRA PIN. We generate excel CSV uploaded on a payment system."*

| What you asked | Delivered | Menu / Route |
|---|---|---|
| Labour register — Name, **ID No, KRA PIN**, Profession, Contact, **daily Rate** | Casual Labour master (rate set per worker at registration) | Workforce → Casual Labour → `labour/labourers` |
| **Skilled / Unskilled** | Skill classification on each labourer | `labour/labourers` |
| Daily attendance | Attendance records (present / half-day) | `labour/attendances` |
| **Weekly attendance (Saturday → Friday)** | Weekly cycle auto-resolved | `labour/payrolls` |
| Wage = days worked × daily rate, paid end of week | Weekly payroll generation (flat rate) | `labour/payrolls` → **Generate Payroll** |
| **Excel/CSV** for your payment system | **Export CSV / Excel** of the weekly payroll | `labour/payrolls/{id}/export` (button on payroll page) |

*Note: the export currently uses a sensible default column layout. Please share a sample CSV from your payment system so we match the exact columns.*

---

## 3. Procurement & Inventory — per Site ✅

> Your feedback: *"Materials at site, Materials received, Materials consumed, Equipment at site, Material requests, Purchase requests, Material transfer, Equipment maintenance, Low stock alert … add the above for ease of reference as per site."*

These already exist as full modules; in addition, a **single per-site consolidated view** now shows everything for one site in one place:

| What you asked | Where |
|---|---|
| Per-site overview: materials at site, equipment at site, low-stock alerts, open material & purchase requests, subcontractors, labourers | **Site → Consolidated Overview** → `sites/{id}/consolidated` |
| Materials received / purchase requests | Purchasing module |
| Materials consumed / material requests | Material Issuance module |
| Material transfer | Material Transfers module |
| Equipment at site / maintenance | Equipment module |
| Low stock alert | Inventory → Stock Alerts |

---

## 4. Progress of Works ✅ (already in the system)

> Your feedback: *"Images, sections done."*

Covered by the existing **Site Progress Reporting** module — daily/weekly/monthly reports with work items (sections done) and image attachments.

---

## 5. Reports (for management) ✅

| Report | Route |
|---|---|
| Subcontractor summary (certified / paid / retained / withheld / outstanding) | `reports/subcontractor-summary` |
| Labour summary (weekly payroll totals) | `reports/labour-summary` |

---

## Items awaiting your input / decision

1. **Payment CSV format** — please share the exact sample CSV files (Labour + Subcontractor) your payment system expects; we will match the columns.
2. **VAT** — confirmed as manual (no eTIMS). VAT rate currently 16% (configurable). Tax receipt prints only on request.
3. **Small tools — issuing & return person:** the system records the issuing/receiving **staff user** for equipment/tools, but does **not yet** record the individual **worker a small tool is issued to / returned by**. This can be added if required.
4. **Live demonstration:** we can walk through the full flow (subcontractor payment certificate, labour weekly payroll + CSV, per-site overview) on a screen-share and adjust as needed.

---

*Prepared for client review — CapitalIcon Construction ERP.*
