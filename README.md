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
php artisan serve         # http://127.0.0.1:8000  (login: root@yoola.com / secret)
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

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 👥 Contributors

### 🏆 Team Lead

<p align="center">
  <a href="https://github.com/MahfujuRahman">
    <img src="https://github.com/MahfujuRahman.png" width="110" style="border-radius:50%; box-shadow: 0px 0px 15px rgba(0,0,0,0.2);">
  </a>
</p>

<p align="center">
  <a href="https://github.com/MahfujuRahman">
    <img src="https://img.shields.io/badge/S._M._Mahfujur_Rahman-SWE(Team_Lead)-0f172a?style=for-the-badge&logo=github&logoColor=white" />
  </a>
</p>

<p align="center">
  <a href="https://github.com/MahfujuRahman">
    <img src="https://img.shields.io/badge/dynamic/json?label=Organization&query=$.company&url=https%3A%2F%2Fapi.github.com%2Fusers%2FMahfujuRahman&color=0d9488&style=for-the-badge&logo=github&logoColor=white">
  </a>
  &nbsp;
  <a href="https://github.com/MahfujuRahman">
    <img src="https://img.shields.io/badge/Profile-View_on_GitHub-10b981?style=for-the-badge&logo=github&logoColor=white" />
  </a>
</p>

---

### 🔧 Senior Backend Developers

<p align="center">
  &nbsp;&nbsp;
  <a href="https://github.com/jobeda07">
    <img src="https://github.com/jobeda07.png" width="100" style="border-radius:50%; box-shadow: 0px 0px 12px rgba(0,0,0,0.15); margin: 0 16px;">
  </a>
</p>

<p align="center">
  &nbsp;
  <a href="https://github.com/jobeda07">
    <img src="https://img.shields.io/badge/jobeda07-Senior_Backend_Dev-1E40AF?style=for-the-badge&logo=github&logoColor=white" />
  </a>
</p>

<p align="center">
  &nbsp;
  <a href="https://github.com/jobeda07">
    <img src="https://img.shields.io/badge/Profile-jobeda07-6366f1?style=for-the-badge&logo=github&logoColor=white" />
  </a>
</p>


