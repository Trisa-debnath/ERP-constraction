<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex">
    <title>CapitalIcon Construction ERP — Client Feedback & Delivery</title>
    <style>
        :root { --ink:#0F172A; --muted:#64748B; --line:#E2E6EA; --brand:#FF6A00; --bg:#F6F8FB; --card:#fff; --ok:#059669; --warn:#D97706; }
        * { box-sizing: border-box; }
        body { margin:0; background:var(--bg); color:var(--ink); font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif; line-height:1.55; }
        .wrap { max-width: 960px; margin: 0 auto; padding: 32px 20px 64px; }
        header.top { background: linear-gradient(135deg,#0F172A,#1E293B); color:#fff; border-radius:20px; padding:32px; }
        header.top h1 { margin:0 0 6px; font-size:26px; }
        header.top p { margin:0; color:#CBD5E1; }
        .access { margin-top:16px; display:flex; flex-wrap:wrap; gap:10px; }
        .pill { display:inline-block; background:rgba(255,255,255,.12); color:#fff; border-radius:999px; padding:6px 14px; font-size:13px; }
        .card { background:var(--card); border:1px solid var(--line); border-radius:16px; padding:24px; margin-top:20px; }
        .fb-head { display:flex; align-items:center; gap:12px; flex-wrap:wrap; margin-bottom:10px; }
        .date { background:#FFF7E8; color:#B45309; border-radius:8px; padding:4px 10px; font-size:12px; font-weight:700; white-space:nowrap; }
        .fb-title { font-size:18px; font-weight:700; margin:0; }
        .status { margin-left:auto; font-size:12px; font-weight:700; border-radius:999px; padding:4px 12px; }
        .status.done { background:#ECFDF5; color:var(--ok); }
        .status.pend { background:#FEF3C7; color:var(--warn); }
        blockquote { margin:0 0 14px; padding:12px 16px; background:var(--bg); border-left:3px solid var(--brand); border-radius:8px; color:#334155; font-style:italic; }
        table { width:100%; border-collapse:collapse; font-size:14px; }
        th, td { text-align:left; padding:9px 10px; border-bottom:1px solid #F1F5F9; vertical-align:top; }
        th { color:var(--muted); font-weight:600; font-size:12px; text-transform:uppercase; letter-spacing:.03em; }
        a.route { color:#0EA5E9; text-decoration:none; font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size:13px; }
        a.route:hover { text-decoration:underline; }
        .sec-title { font-size:13px; text-transform:uppercase; letter-spacing:.06em; color:var(--muted); margin:36px 0 4px; font-weight:700; }
        ul.notes { margin:6px 0 0; padding-left:18px; }
        ul.notes li { margin:6px 0; }
        footer { margin-top:32px; color:var(--muted); font-size:13px; text-align:center; }
        .legend { font-size:13px; color:var(--muted); margin-top:10px; }
    </style>
</head>
<body>
<div class="wrap">
    <header class="top">
        <h1>CapitalIcon Construction ERP</h1>
        <p>Client Feedback &amp; Delivery Log — each item below shows the date, what was requested, and where it now lives in the system.</p>
        <div class="access">
            <span class="pill">Access: {{ rtrim(config('app.url'), '/') }}</span>
            <span class="pill">Login: root@yoola.com / secret</span>
            <span class="pill">Demo data loaded</span>
        </div>
    </header>

    <p class="legend">Route links open the relevant screen (login required for the app itself). Base URL: <strong>{{ rtrim(config('app.url'), '/') }}</strong></p>

    {{-- ============ FEEDBACK 1 ============ --}}
    <div class="card">
        <div class="fb-head">
            <span class="date">28 Jun 2026</span>
            <h2 class="fb-title">Subcontractors Management</h2>
            <span class="status done">Delivered</span>
        </div>
        <blockquote>"Subcontractor's agreement, Name, Contact, Agreed quote, KRA PIN, ID/Passport No … paid per work percentage done less retention of 10%, 3% withholding, advance payment and retentions … payments made every week."</blockquote>
        <table>
            <thead><tr><th>Requested</th><th>Delivered</th><th>Where</th></tr></thead>
            <tbody>
                <tr><td>Register (Name, Contact, KRA PIN, ID/Passport, agreement)</td><td>Subcontractor master + agreement file</td><td><a class="route" href="{{ url('/subcontractors/subcontractors') }}">/subcontractors/subcontractors</a></td></tr>
                <tr><td>Agreed quote / work order</td><td>Contracts (value, scope, dates)</td><td><a class="route" href="{{ url('/subcontractors/contracts') }}">/subcontractors/contracts</a></td></tr>
                <tr><td>% work done − previous − 3% withholding − advance − retention</td><td>Interim Payment Certificate (auto-calculated)</td><td><a class="route" href="{{ url('/subcontractors/certificates') }}">/subcontractors/certificates</a></td></tr>
                <tr><td>10% retention, released 90 days after contract</td><td>Retention ledger + auto-release</td><td><a class="route" href="{{ url('/subcontractors/statements') }}">/subcontractors/statements</a></td></tr>
                <tr><td>Weekly payment + printed record</td><td>Certificate workflow + PDF print</td><td>Certificate page → Print</td></tr>
                <tr><td>Payment file for payment system</td><td>Export CSV / Excel</td><td><a class="route" href="{{ url('/subcontractors/certificates/export') }}">/subcontractors/certificates/export</a></td></tr>
            </tbody>
        </table>
    </div>

    {{-- ============ FEEDBACK 2 ============ --}}
    <div class="card">
        <div class="fb-head">
            <span class="date">28 Jun 2026</span>
            <h2 class="fb-title">Labour at Site (Casual Workers)</h2>
            <span class="status done">Delivered</span>
        </div>
        <blockquote>"Skilled and Unskilled casual workers paid a daily rate, all payments end of week — Saturday to Friday, attendances accumulated Friday, paid Saturday. Daily attendance: Name, Designation, ID No, Contact, Rate, KRA PIN. We generate excel/CSV uploaded on a payment system."</blockquote>
        <table>
            <thead><tr><th>Requested</th><th>Delivered</th><th>Where</th></tr></thead>
            <tbody>
                <tr><td>Register (Name, ID No, KRA PIN, profession, contact, daily rate)</td><td>Casual Labour master (rate set per worker)</td><td><a class="route" href="{{ url('/labour/labourers') }}">/labour/labourers</a></td></tr>
                <tr><td>Skilled / Unskilled</td><td>Skill classification</td><td><a class="route" href="{{ url('/labour/labourers') }}">/labour/labourers</a></td></tr>
                <tr><td>Daily attendance</td><td>Attendance records</td><td><a class="route" href="{{ url('/labour/attendances') }}">/labour/attendances</a></td></tr>
                <tr><td>Weekly (Saturday→Friday), wage = days × rate</td><td>Weekly payroll generation</td><td><a class="route" href="{{ url('/labour/payrolls') }}">/labour/payrolls</a></td></tr>
                <tr><td>Excel/CSV for payment system</td><td>Export CSV / Excel (payroll page)</td><td>Payroll page → Export</td></tr>
            </tbody>
        </table>
    </div>

    {{-- ============ FEEDBACK 3 ============ --}}
    <div class="card">
        <div class="fb-head">
            <span class="date">28 Jun 2026</span>
            <h2 class="fb-title">Procurement &amp; Inventory — per Site</h2>
            <span class="status done">Delivered</span>
        </div>
        <blockquote>"Materials at site, received, consumed, equipment at site, material requests, purchase requests, material transfer, equipment maintenance, low stock alert … add the above for ease of reference as per site."</blockquote>
        <table>
            <thead><tr><th>Requested</th><th>Delivered</th><th>Where</th></tr></thead>
            <tbody>
                <tr><td>All procurement &amp; inventory for one site in one place</td><td>Site Consolidated Overview (materials, equipment, alerts, requests, subcontractors, labour)</td><td>Site → Consolidated Overview (<code>/sites/{id}/consolidated</code>)</td></tr>
                <tr><td>Progress of works — images, sections done</td><td>Existing Progress Reporting module</td><td>Progress Reports</td></tr>
            </tbody>
        </table>
    </div>

    {{-- ============ FEEDBACK 4 ============ --}}
    <div class="card">
        <div class="fb-head">
            <span class="date">30 Jun 2026</span>
            <h2 class="fb-title">Tax, Retention &amp; Pay Rules (answers to our questions)</h2>
            <span class="status done">Applied</span>
        </div>
        <blockquote>"VAT is what's applicable … tax receipt to be an option. Retention released 90 days after lapse of contract. Flat rate labour. Daily rate varies per individual, controlled by whoever registers. Subcontractor payment = % of work done less previous payments, 3% withholding, advance and retentions."</blockquote>
        <table>
            <thead><tr><th>Decision</th><th>How it was applied</th></tr></thead>
            <tbody>
                <tr><td>VAT applicable, tax receipt optional</td><td>VAT recorded on certificates; on-demand Tax Receipt for VAT-registered subcontractors</td></tr>
                <tr><td>Retention released 90 days after contract</td><td>Auto retention-release scheduled daily</td></tr>
                <tr><td>Flat labour rate, per individual</td><td>Manual daily rate per worker; no overtime</td></tr>
                <tr><td>Subcontractor payment formula</td><td>% work − previous − retention − advance − 3% withholding</td></tr>
            </tbody>
        </table>
    </div>

    {{-- ============ FEEDBACK 5 ============ --}}
    <div class="card">
        <div class="fb-head">
            <span class="date">01 Jul 2026</span>
            <h2 class="fb-title">Taxation — no eTIMS (manual)</h2>
            <span class="status done">Applied</span>
        </div>
        <blockquote>"For this, we will not add eTIMS — it will be done manually."</blockquote>
        <p style="margin:0;color:#334155;">No external tax-device integration was built. VAT is recorded and a tax receipt can be printed on request; fiscalisation is handled manually outside the system.</p>
    </div>

    {{-- ============ REPORTS ============ --}}
    <div class="sec-title">Management Reports</div>
    <div class="card" style="margin-top:6px;">
        <table>
            <tbody>
                <tr><td>Subcontractor summary (certified / paid / retained / withheld / outstanding)</td><td><a class="route" href="{{ url('/reports/subcontractor-summary') }}">/reports/subcontractor-summary</a></td></tr>
                <tr><td>Labour summary (weekly payroll totals)</td><td><a class="route" href="{{ url('/reports/labour-summary') }}">/reports/labour-summary</a></td></tr>
            </tbody>
        </table>
    </div>

    <footer>
        CapitalIcon Construction ERP · Feedback &amp; Delivery Log · Last updated {{ now()->format('d M Y') }}
    </footer>
</div>
</body>
</html>
