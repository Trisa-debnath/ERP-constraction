# BuildAxis Construction ERP

**BuildAxis Construction ERP** is a web-based Enterprise Resource Planning (ERP) system for managing construction projects and day-to-day site operations. It brings project, site, workforce, material, equipment, progress, approval, and management reporting workflows together in one platform.

> **Project type:** University final-year project  
> **Project domain:** Construction Project & Site Management

## Features

- Manage multiple construction projects and sites, including their status and site-level resources.
- View project, site, work progress, approval, budget, and operational summaries on the dashboard.
- Manage employees, departments, designations, site assignments, shifts, and attendance.
- Record daily casual labour attendance, generate weekly payroll, and export payroll data to CSV/Excel.
- Track construction inventory, site/store stock, low-stock alerts, adjustments, issues, returns, and stock ledgers.
- Manage purchase requests and material reorders.
- Transfer materials between sites and track approvals, dispatch, and receipt.
- Manage equipment registers, site assignments, movements, meter readings, status, and maintenance.
- Create daily, weekly, or monthly progress reports with work items and image attachments, and route them through review and approval.
- Manage subcontractor profiles and contracts, payment certificates, advances, retention, and statements.
- Generate site/project, inventory, labour, subcontractor, equipment, maintenance, and cost reports.
- Control user access with roles and permissions, and manage approvals, notifications, activity logs, documents, and media.
- Print or export supported reports as PDF, CSV, or Excel files.

## Technology Stack

| Area | Technology |
|---|---|
| Backend | PHP 8.2+, Laravel 12 |
| Frontend build | Vite, Laravel Vite Plugin |
| CSS | Tailwind CSS 4 |
| JavaScript | JavaScript, Axios, SweetAlert2 |
| Database | Laravel-supported relational database; configured through `.env` |
| Authentication and API tokens | Laravel authentication, Laravel Sanctum |
| Roles and permissions | Spatie Laravel Permission |
| PDF and spreadsheets | Laravel DomPDF, Maatwebsite Excel |
| Activity logging and backups | Spatie Activitylog, Spatie Backup |
| Real-time client libraries | Laravel Echo, Pusher JS |

> See [`composer.json`](composer.json) and [`package.json`](package.json) for the complete Composer and npm dependency lists. Third-party services such as Pusher or Stripe require their own credentials and configuration.

## Screenshots

### 1. Dashboard — Operational Summary

An overview of active projects and sites, pending approvals, labour attendance, project insights, timelines, budget utilization, and site performance.

![BuildAxis ERP dashboard overview](docs/screenshots/dashboard-overview.png)

### 2. Dashboard — Progress and Performance Metrics

The dashboard's lower section shows budget breakdowns, planned versus actual progress, and site-level performance.

![Dashboard metrics and project performance](docs/screenshots/dashboard-metrics.png)

### 3. Employee Directory

Browse employees by name, department, designation, primary site, and account status. The directory also supports adding employees and filtering the list.

![Employee directory](docs/screenshots/employee-directory.png)

### 4. Equipment site assignment

Review which equipment is assigned to each site, along with assignment periods, handover and condition details, and meter snapshots.

![Equipment site assignments](docs/screenshots/equipment-site-assignments.png)

### 5. Material transfer

Create a transfer request by selecting the source and destination sites and stores. Requests can then proceed through approval, dispatch, and receipt tracking.

![Create a material transfer](docs/screenshots/material-transfer.png)

### 6. Progress reports

Search and filter site progress reports, review their reporting periods and statuses, or create a new report.

![Progress report register](docs/screenshots/progress-reports.png)

### 7. User and Role Management

Manage ERP users, assigned roles, and account statuses. Role and permission settings control access to system features.

![Users and roles](docs/screenshots/users-and-roles.png)

### 8. Project/site cost report

Filter by project and site to review and print summaries of material, equipment, maintenance, labour, and other costs.

![Project and site cost report](docs/screenshots/project-site-cost-report.png)

### 9. Inventory stock overview

Review tracked stock lines, low- or out-of-stock conditions, balances by site and store, reorder thresholds, and material costs.

![Inventory stock overview](docs/screenshots/inventory-stock-overview.png)

## Run Locally

### Requirements

- PHP **8.2 or later**
- Composer
- Node.js and npm
- A Laravel-supported database server (such as MySQL), or another database configured in `.env`

### Installation

```bash
composer install
npm install
```

Set `APP_URL` and your database connection values (`DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD`) in `.env`. Then run:

```bash
php artisan key:generate
php artisan migrate --seed
npm run build
php artisan serve
```

When the server starts, open `http://127.0.0.1:8000` in your browser. During development, run `npm run dev` in a separate terminal to compile frontend assets.

> Check the relevant seeders and local project configuration for any seeded accounts or demo data. Change default/demo credentials before real-world use, and never commit `.env` secrets to the repository.

## Team Members

1. Trisa Rani Debanth
2. Jubeda Kahtun
3. Sabikun Nahar

---

This repository contains the application code and documentation for a Construction ERP developed as a university final-year project.
