<p align="center">
  <img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="340" alt="Laravel Logo">
</p>

<h1 align="center">🛵 Construction ERP</h1>

<p align="center">
  A production-ready delivery platform built on Laravel 12, supporting Food Orders, Express Courier delivery, and a full Admin panel — with real-time driver tracking, zone-based pricing engine, and multi-role authentication.
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-12-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" />
  <img src="https://img.shields.io/badge/PHP-8.4-777BB4?style=for-the-badge&logo=php&logoColor=white" />
  <img src="https://img.shields.io/badge/Redis-Queue%20%26%20Cache-DC382D?style=for-the-badge&logo=redis&logoColor=white" />
  <img src="https://img.shields.io/badge/MySQL-Database-4479A1?style=for-the-badge&logo=mysql&logoColor=white" />
  <img src="https://img.shields.io/badge/Stripe-Payments-635BFF?style=for-the-badge&logo=stripe&logoColor=white" />
  <img src="https://img.shields.io/badge/Twilio-SMS%20%26%20WhatsApp-F22F46?style=for-the-badge&logo=twilio&logoColor=white" />
  <img src="https://img.shields.io/badge/Pusher-Real--time-300D4F?style=for-the-badge&logo=pusher&logoColor=white" />
</p>

## 🚀 Local Setup

```bash
composer install
npm install && npm run build
cp .env.example .env      # then set DB + APP_URL
php artisan key:generate
php artisan migrate --seed
php artisan serve         # http://127.0.0.1:8000  (login: admin@erp.com / secret)
```

**Local notes**
- PHP **8.3+** works (`spatie/laravel-activitylog` pinned to `^4.12` for 8.3 compatibility).
- No Redis required locally: set `CACHE_STORE=database` and `QUEUE_CONNECTION=database` in `.env`
  (or install `predis/predis` + a Redis server to use Redis).
- `DEMO_MODE=true` blocks write actions in the UI; tests run with `DEMO_MODE=false`.

### New scope modules
- **Subcontractors** — master, contracts, Interim Payment Certificates (retention 10% + 3%
  withholding + advance recovery), statements, retention auto-release, VAT tax receipts.
- **Casual Labour** — labourer master, Saturday→Friday weekly attendance and payroll,
  CSV/XLSX export (column map in `LabourWeeklyPayrollExport::columns()`).
- Business defaults: `config/construction.php` (`tax.vat_rate`, `subcontractor.*`, `labour.week_start`).
- Retention release schedule: `php artisan subcontractors:release-retention` (daily).

