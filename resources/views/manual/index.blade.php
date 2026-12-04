<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex">
    <title>CapitalIcon Construction ERP — ব্যবহার নির্দেশিকা (বাংলা)</title>
    <style>
        :root { --ink:#0F172A; --muted:#64748B; --line:#E2E6EA; --brand:#2563EB; --bg:#F6F8FB; --card:#fff; --ok:#059669; --blue:#0EA5E9; }
        * { box-sizing:border-box; }
        body { margin:0; background:var(--bg); color:var(--ink); font-family:"Noto Sans Bengali","Hind Siliguri",-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,sans-serif; line-height:1.75; }
        .layout { max-width:1180px; margin:0 auto; display:flex; gap:28px; padding:24px 20px 80px; align-items:flex-start; }
        nav.toc { position:sticky; top:20px; width:270px; flex:0 0 270px; background:var(--card); border:1px solid var(--line); border-radius:16px; padding:18px; max-height:calc(100vh - 40px); overflow:auto; }
        nav.toc h3 { margin:0 0 12px; font-size:14px; color:var(--muted); text-transform:uppercase; letter-spacing:.04em; }
        nav.toc a { display:block; color:var(--ink); text-decoration:none; font-size:14px; padding:6px 10px; border-radius:8px; }
        nav.toc a:hover { background:var(--bg); color:var(--brand); }
        main { flex:1; min-width:0; }
        header.top { background:linear-gradient(135deg,#0F172A,#1E293B); color:#fff; border-radius:20px; padding:30px; margin-bottom:22px; }
        header.top h1 { margin:0 0 6px; font-size:26px; }
        header.top p { margin:0; color:#CBD5E1; }
        section.card { background:var(--card); border:1px solid var(--line); border-radius:16px; padding:24px 26px; margin-bottom:20px; scroll-margin-top:20px; }
        section.card h2 { margin:0 0 4px; font-size:20px; }
        .tag { display:inline-block; font-size:12px; font-weight:700; border-radius:999px; padding:3px 12px; background:#FFF7E8; color:#B45309; margin-bottom:12px; }
        .tag.new { background:#ECFDF5; color:var(--ok); }
        h4 { margin:16px 0 6px; font-size:15px; color:var(--brand); }
        p { margin:8px 0; }
        ol, ul { margin:8px 0; padding-right:0; padding-left:22px; }
        li { margin:4px 0; }
        code { background:var(--bg); border:1px solid var(--line); border-radius:6px; padding:1px 7px; font-size:13px; font-family:ui-monospace,Menlo,monospace; direction:ltr; display:inline-block; }
        .menu { color:var(--blue); font-weight:600; }
        .note { background:#FFFBEB; border-right:3px solid var(--brand); border-radius:8px; padding:10px 14px; margin:12px 0; font-size:14px; }
        table { width:100%; border-collapse:collapse; font-size:14px; margin:10px 0; }
        th,td { border:1px solid var(--line); padding:8px 10px; text-align:right; vertical-align:top; }
        th { background:var(--bg); }
        footer { color:var(--muted); font-size:13px; text-align:center; margin-top:24px; }
        @media (max-width:860px){ .layout{flex-direction:column;} nav.toc{position:static;width:100%;flex:none;max-height:none;} }
    </style>
</head>
<body>
<div class="layout">
    <nav class="toc">
        <h3>সূচিপত্র</h3>
        <a href="#intro">০. শুরুর কথা ও লগইন</a>
        <a href="#dashboard">১. ড্যাশবোর্ড</a>
        <a href="#site">২. সাইট ও প্রজেক্ট</a>
        <a href="#progress">৩. প্রোগ্রেস রিপোর্ট</a>
        <a href="#document">৪. ডকুমেন্ট</a>
        <a href="#inventory">৫. ইনভেন্টরি</a>
        <a href="#purchase">৬. পারচেজ ও রিঅর্ডার</a>
        <a href="#issuance">৭. মেটেরিয়াল ইস্যু</a>
        <a href="#transfer">৮. মেটেরিয়াল ট্রান্সফার</a>
        <a href="#attendance">৯. স্টাফ অ্যাটেনডেন্স</a>
        <a href="#occupancy">১০. অকুপেন্সি</a>
        <a href="#equipment">১১. ইকুইপমেন্ট</a>
        <a href="#subcontractor">১২. সাবকন্ট্রাক্টর ★</a>
        <a href="#labour">১৩. ক্যাজুয়াল লেবার ও পেরোল ★</a>
        <a href="#vat">১৪. VAT ও ট্যাক্স রিসিট ★</a>
        <a href="#consolidated">১৫. সাইট ওভারভিউ ★</a>
        <a href="#reports">১৬. রিপোর্ট</a>
        <a href="#rbac">১৭. রোল ও পারমিশন</a>
        <a href="#print">১৮. প্রিন্ট ও আর্কাইভ</a>
    </nav>

    <main>
        <header class="top">
            <h1>CapitalIcon Construction ERP — ব্যবহার নির্দেশিকা</h1>
            <p>কোথা থেকে কী হয়, কীভাবে হয় — পুরো সিস্টেমের সহজ বাংলা গাইড। ★ চিহ্নিত অংশগুলো নতুন যোগ করা।</p>
        </header>

        <section class="card" id="intro">
            <h2>০. শুরুর কথা ও লগইন</h2>
            <p>এটি একটি মাল্টি-সাইট কনস্ট্রাকশন ম্যানেজমেন্ট সিস্টেম — অনেকগুলো সাইট, তাদের মালামাল, যন্ত্রপাতি, শ্রমিক, সাবকন্ট্রাক্টর ও রিপোর্ট একটা জায়গা থেকে চালানো যায়।</p>
            <h4>লগইন</h4>
            <ol>
                <li>ব্রাউজারে সিস্টেমের ঠিকানা খুলুন (যেমন <code>http://127.0.0.1:8000</code>)।</li>
                <li>ইমেইল ও পাসওয়ার্ড দিন (ডেমো: <code>admin@erp.com</code> / <code>secret</code>)।</li>
                <li>লগইন করলে বাঁ পাশে <b>সাইডবার মেনু</b> আসবে — সব কাজ এখান থেকে।</li>
            </ol>
            <div class="note">আপনি কোন কোন মেনু দেখবেন তা নির্ভর করে আপনার <b>role</b>-এর উপর (দেখুন ১৭ নম্বর)। Super Admin সব দেখে।</div>
        </section>

        <section class="card" id="dashboard">
            <h2>১. ড্যাশবোর্ড</h2>
            <p><b>কী:</b> লগইনের পর প্রথম পেজ — পুরো ব্যবসার সারসংক্ষেপ।</p>
            <p><b>কোথায়:</b> মেনু <span class="menu">Dashboard</span></p>
            <h4>কী দেখায়</h4>
            <ul>
                <li>মোট সাইট, চলমান প্রজেক্ট, মোট কর্মী, আজকের হাজিরা</li>
                <li>মেটেরিয়াল রিকোয়েস্ট, কম-স্টক অ্যালার্ট, সাম্প্রতিক প্রোগ্রেস রিপোর্ট</li>
                <li>বিভিন্ন চার্ট (সাইট পারফরম্যান্স, ইনভেন্টরি, হাজিরার ট্রেন্ড)</li>
            </ul>
        </section>

        <section class="card" id="site">
            <h2>২. সাইট ও প্রজেক্ট ম্যানেজমেন্ট</h2>
            <p><b>কী:</b> প্রতিটি কনস্ট্রাকশন সাইট ও তার প্রজেক্টের তথ্য।</p>
            <p><b>কোথায়:</b> <span class="menu">Project Management → Sites</span></p>
            <h4>কীভাবে নতুন সাইট যোগ করবেন</h4>
            <ol>
                <li>Sites পেজে <b>Add Site</b>-এ ক্লিক করুন।</li>
                <li>সাইটের নাম, প্রজেক্ট কোড, লোকেশন (ম্যাপ থেকেও সিলেক্ট করা যাবে), শুরু/শেষ তারিখ, আনুমানিক বাজেট, সাইট ম্যানেজার দিন।</li>
                <li>Status বাছুন: Planning / Active / On Hold / Completed / Cancelled।</li>
                <li>Save করুন।</li>
            </ol>
            <p>প্রতিটি সাইটের <b>Show</b> পেজে গেলে তার store, ম্যানেজার, স্ট্যাটাস-হিস্ট্রি, ফাইল দেখা যায়। সাইট archive/active টগলও করা যায়।</p>
            <div class="note">সাইটের ভেতরের সব কিছু (মালামাল, যন্ত্রপাতি, শ্রমিক, সাবকন্ট্রাক্টর) এক পেজে দেখতে <b>Consolidated Overview</b> বাটন — দেখুন ১৫ নম্বর।</div>
        </section>

        <section class="card" id="progress">
            <h2>৩. প্রোগ্রেস রিপোর্ট (কাজের অগ্রগতি)</h2>
            <p><b>কী:</b> সাইটের দৈনিক/সাপ্তাহিক/মাসিক কাজের রিপোর্ট — ছবি ও সেকশন সহ।</p>
            <p><b>কোথায়:</b> <span class="menu">Project Management → Progress Reports</span></p>
            <h4>কীভাবে</h4>
            <ol>
                <li>Create-এ গিয়ে সাইট, তারিখ, সুপারভাইজার বাছুন।</li>
                <li>কী কাজ হয়েছে, কী চলছে, শ্রমিক সংখ্যা, সমস্যা লিখুন; <b>ছবি</b> যোগ করুন।</li>
                <li>Submit করুন → Site Manager review/approve করবে।</li>
            </ol>
            <p>ওয়ার্ক আইটেম দিয়ে "কোন সেকশন কত % শেষ" তা রাখা যায়।</p>
        </section>

        <section class="card" id="document">
            <h2>৪. ডকুমেন্ট ও ছবি ম্যানেজমেন্ট</h2>
            <p><b>কী:</b> সাইট-ভিত্তিক ফাইল রাখা — ড্রয়িং, চুক্তি, রিপোর্ট, ছবি।</p>
            <p><b>কোথায়:</b> <span class="menu">Documents</span></p>
            <p>ফোল্ডার, ক্যাটেগরি, ভার্সন কন্ট্রোল ও ডাউনলোড সাপোর্ট করে (JPG, PNG, PDF, DOC, XLS ইত্যাদি)।</p>
        </section>

        <section class="card" id="inventory">
            <h2>৫. ইনভেন্টরি (মালামাল ও স্টক)</h2>
            <p><b>কোথায়:</b> <span class="menu">Material Management → Inventory</span></p>
            <h4>প্রধান অংশ</h4>
            <ul>
                <li><b>Materials:</b> মালামালের তালিকা (কোড, নাম, ক্যাটেগরি, ইউনিট, দাম, রিঅর্ডার লেভেল)।</li>
                <li><b>Suppliers:</b> সরবরাহকারীর তালিকা।</li>
                <li><b>Stocks:</b> কোন সাইটে কোন মাল কত আছে।</li>
                <li><b>Stock Alerts:</b> কম-স্টক / স্টক-আউট / বেশি-স্টক সতর্কতা।</li>
                <li><b>Stock Adjustments:</b> নষ্ট/হারানো/সংশোধন এন্ট্রি।</li>
            </ul>
            <div class="note">স্টক রিঅর্ডার লেভেলে নামলে সিস্টেম নিজে অ্যালার্ট তৈরি করে (একটি নির্ধারিত সময়সূচি অনুযায়ী)।</div>
        </section>

        <section class="card" id="purchase">
            <h2>৬. পারচেজ ও রিঅর্ডার</h2>
            <p><b>কী:</b> স্টক কমে গেলে কেনার অনুরোধ ও মাল রিসিভ (GRN)।</p>
            <p><b>কোথায়:</b> <span class="menu">Material Management → Purchasing</span></p>
            <h4>ধাপ</h4>
            <ol>
                <li><b>Reorder Request:</b> কোন মাল কত লাগবে অনুরোধ তৈরি → সাইট-লেভেলে অনুমোদন।</li>
                <li><b>Goods Receipt (GRN):</b> মাল এলে receipt বানানো হয় (accepted/rejected/damaged পরিমাণসহ) → সাইটের স্টকে যোগ হয়।</li>
            </ol>
            <p>Status: Draft → Pending Authorization → Approved → Purchased → Closed। রেকর্ড প্রিন্ট করা যায়।</p>
        </section>

        <section class="card" id="issuance">
            <h2>৭. মেটেরিয়াল ইস্যু (দুই ধাপে অনুমোদন)</h2>
            <p><b>কী:</b> সাইটের store থেকে মাল বের করা — দুই ধাপে অনুমোদনের পরই।</p>
            <p><b>কোথায়:</b> <span class="menu">Material Management → Material Issuance</span></p>
            <h4>ধাপ</h4>
            <ol>
                <li>ইস্যু রিকোয়েস্ট তৈরি (কোন মাল, কত, কী কাজে)।</li>
                <li><b>ধাপ ১:</b> Site Manager অনুমোদন।</li>
                <li><b>ধাপ ২:</b> Site Office Admin কনফার্ম → কনফার্মেশন রিসিট তৈরি।</li>
                <li>মাল store থেকে ইস্যু → রিসিট প্রিন্ট/সাইন/ফাইল।</li>
            </ol>
        </section>

        <section class="card" id="transfer">
            <h2>৮. সাইট-টু-সাইট মেটেরিয়াল ট্রান্সফার</h2>
            <p><b>কী:</b> এক সাইট থেকে আরেক সাইটে মাল পাঠানো।</p>
            <p><b>কোথায়:</b> <span class="menu">Material Management → Material Transfers</span></p>
            <p><b>ধাপ:</b> রিকোয়েস্ট → অনুমোদন → Dispatch (পাঠানো) → Receive (গ্রহণ কনফার্ম) → Close।
            Status: Pending / Approved / In Transit / Received / Completed।</p>
        </section>

        <section class="card" id="attendance">
            <h2>৯. স্টাফ অ্যাটেনডেন্স</h2>
            <p><b>কী:</b> স্থায়ী কর্মীদের হাজিরা (check-in/out) ও রিপোর্ট।</p>
            <p><b>কোথায়:</b> <span class="menu">Project Management → Attendance</span> (Shifts, Records, Reports)</p>
            <div class="note">দৈনিক মজুরির <b>ক্যাজুয়াল শ্রমিক</b>দের জন্য আলাদা মডিউল আছে — দেখুন ১৩ নম্বর।</div>
        </section>

        <section class="card" id="occupancy">
            <h2>১০. অকুপেন্সি (সাইটে কে থাকছে)</h2>
            <p><b>কী:</b> সাইটে কারা অবস্থান করছে তার রেকর্ড (Staff, Contractor, Consultant, Visitor, Vendor)।</p>
            <p><b>কোথায়:</b> <span class="menu">Project Management → Occupancy</span></p>
        </section>

        <section class="card" id="equipment">
            <h2>১১. ইকুইপমেন্ট (যন্ত্রপাতি)</h2>
            <p><b>কী:</b> মেশিন, গাড়ি, টুলস ইত্যাদির রেকর্ড ও রক্ষণাবেক্ষণ।</p>
            <p><b>কোথায়:</b> <span class="menu">Resource Management → Equipment</span></p>
            <h4>অংশ</h4>
            <ul>
                <li><b>Equipment:</b> তালিকা (ক্যাটেগরি: Heavy Machinery, Vehicles, Tools ইত্যাদি; working/condition status)।</li>
                <li><b>Movement (Arrival/Dispatch):</b> কোন যন্ত্র কবে কোথায় এলো/গেল, mileage/hour-meter, কে দিল/নিল।</li>
                <li><b>Maintenance:</b> সার্ভিস তারিখ, খরচ, পরের সার্ভিস রিমাইন্ডার।</li>
            </ul>
        </section>

        <section class="card" id="subcontractor">
            <h2>১২. সাবকন্ট্রাক্টর ম্যানেজমেন্ট <span class="tag new">নতুন</span></h2>
            <p><b>কী:</b> সাবকন্ট্রাক্টর, তাদের চুক্তি ও কাজের % অনুযায়ী পেমেন্ট।</p>
            <p><b>কোথায়:</b> <span class="menu">Workforce → Subcontractors</span></p>
            <h4>ধাপে ধাপে</h4>
            <ol>
                <li><b>Subcontractors:</b> নতুন সাবকন্ট্রাক্টর যোগ করুন — নাম, ধরন (individual/company), যোগাযোগ, <b>KRA PIN</b>, ID/Passport, VAT আছে কিনা, চুক্তির ফাইল।</li>
                <li><b>Contracts:</b> একটি সাইটের জন্য work-order — চুক্তি মূল্য, retention % (ডিফল্ট ১০%), withholding % (ডিফল্ট ৩%), advance, শুরু/শেষ তারিখ। শেষ তারিখের <b>৯০ দিন পর</b> retention ফেরতের তারিখ নিজে হিসাব হয়।</li>
                <li><b>Payment Certificates (IPC):</b> কাজের % দিলে সিস্টেম নিজে হিসাব করে —
                    <br><code>gross = (% × চুক্তি মূল্য) − আগের কাজের মূল্য − retention − advance recovery</code>,
                    <br>তারপর <code>net = gross − withholding ৩%</code> (VAT থাকলে আলাদা রেকর্ড হয়)।</li>
                <li>সার্টিফিকেট: Draft → Submit → Approve → Paid। Approve করলে retention একটা ledger-এ জমা হয়।</li>
                <li><b>Statements:</b> প্রতিটি চুক্তির certified/paid/retained/withheld/outstanding হিসাব।</li>
            </ol>
            <h4>হিসাবের উদাহরণ</h4>
            <table>
                <tr><th>ধাপ</th><th>টাকা</th></tr>
                <tr><td>চুক্তি ১০,০০,০০০; কাজ ৩০%</td><td>৩,০০,০০০</td></tr>
                <tr><td>বাদ retention ১০%</td><td>−৩০,০০০</td></tr>
                <tr><td>বাদ advance recovery</td><td>−৫০,০০০</td></tr>
                <tr><td>= কর-পূর্ব</td><td>২,২০,০০০</td></tr>
                <tr><td>বাদ withholding ৩%</td><td>−৬,৬০০</td></tr>
                <tr><td><b>= নিট প্রদেয়</b></td><td><b>২,১৩,৪০০</b></td></tr>
            </table>
            <div class="note">সার্টিফিকেট Print করা যায়; পেমেন্ট সিস্টেমের জন্য <b>Export CSV/Excel</b> আছে (certificates তালিকায়)।</div>
        </section>

        <section class="card" id="labour">
            <h2>১৩. ক্যাজুয়াল লেবার ও সাপ্তাহিক পেরোল <span class="tag new">নতুন</span></h2>
            <p><b>কী:</b> দৈনিক মজুরির শ্রমিক, তাদের হাজিরা ও সপ্তাহ শেষে মজুরি হিসাব।</p>
            <p><b>কোথায়:</b> <span class="menu">Workforce → Casual Labour</span></p>
            <h4>ধাপে ধাপে</h4>
            <ol>
                <li><b>Labourers:</b> শ্রমিক যোগ করুন — নাম, <b>ID No, KRA PIN</b>, পেশা, Skilled/Unskilled, যোগাযোগ, <b>দৈনিক রেট</b> (যিনি এন্ট্রি করছেন তিনি রেট বসান)।</li>
                <li><b>Attendance:</b> দিনে দিনে হাজিরা দিন (পূর্ণ দিন / হাফ দিন)।</li>
                <li><b>Weekly Payroll:</b> সাইট ও সপ্তাহের যেকোনো তারিখ দিন → সিস্টেম <b>শনিবার→শুক্রবার</b> সপ্তাহ ধরে <code>মজুরি = উপস্থিত দিন × দৈনিক রেট</code> হিসাব করে (ফ্ল্যাট রেট, ওভারটাইম নেই)।</li>
                <li>Payroll <b>Finalize</b> করলে লক হয়। <b>Export CSV/Excel</b> দিয়ে পেমেন্ট সিস্টেমে আপলোডযোগ্য ফাইল নামে।</li>
            </ol>
            <div class="note">CSV-এর কলাম এখন একটা ডিফল্ট ফরম্যাটে; পেমেন্ট সিস্টেমের আসল নমুনা পেলে সহজে মিলিয়ে দেওয়া যাবে।</div>
        </section>

        <section class="card" id="vat">
            <h2>১৪. VAT ও ট্যাক্স রিসিট <span class="tag new">নতুন</span></h2>
            <p><b>কী:</b> সাবকন্ট্রাক্টর পেমেন্টে VAT রেকর্ড ও চাইলে ট্যাক্স রিসিট প্রিন্ট।</p>
            <ul>
                <li>VAT রেট ডিফল্ট ১৬% (সেটিংসে বদলানো যায়); VAT-নিবন্ধিত সাবকন্ট্রাক্টরের সার্টিফিকেটে VAT হিসাব হয়।</li>
                <li>সার্টিফিকেট পেজে <b>Tax Receipt</b> বাটন — শুধু চাইলে প্রিন্ট হয়।</li>
                <li>কোনো eTIMS/বাইরের ইন্টিগ্রেশন নেই — ট্যাক্স ফাইলিং ম্যানুয়ালি করা হয়।</li>
            </ul>
        </section>

        <section class="card" id="consolidated">
            <h2>১৫. সাইট Consolidated ওভারভিউ <span class="tag new">নতুন</span></h2>
            <p><b>কী:</b> এক সাইটের সব তথ্য এক পেজে।</p>
            <p><b>কোথায়:</b> কোনো সাইটের <b>Show</b> পেজে <b>“Consolidated Overview”</b> বাটন।</p>
            <p>দেখায়: ওই সাইটের মালামাল, যন্ত্রপাতি, কম-স্টক অ্যালার্ট, খোলা মেটেরিয়াল/পারচেজ রিকোয়েস্ট, সাবকন্ট্রাক্টর চুক্তি ও শ্রমিক — উপরে গণনা (counter) সহ।</p>
        </section>

        <section class="card" id="reports">
            <h2>১৬. রিপোর্ট ও অ্যানালিটিক্স</h2>
            <p><b>কোথায়:</b> <span class="menu">Reporting</span></p>
            <ul>
                <li>সাইট/প্রজেক্ট রিপোর্ট, ইনভেন্টরি রিপোর্ট (স্টক, খরচ, ট্রান্সফার, ইত্যাদি)</li>
                <li><b>Subcontractor Summary</b> — সব চুক্তির certified/paid/retained/withheld/outstanding <span class="tag new">নতুন</span></li>
                <li><b>Labour Summary</b> — সাপ্তাহিক পেরোলের মোট হিসাব <span class="tag new">নতুন</span></li>
                <li>রিপোর্ট PDF/Excel/CSV-তে এক্সপোর্ট করা যায়।</li>
            </ul>
        </section>

        <section class="card" id="rbac">
            <h2>১৭. রোল ও পারমিশন (কে কী দেখবে)</h2>
            <p><b>কী:</b> প্রতিটি ব্যবহারকারীর role অনুযায়ী মেনু ও কাজের অনুমতি।</p>
            <p><b>কোথায়:</b> <span class="menu">Administration → Roles / Users</span></p>
            <h4>ভূমিকা (Roles)</h4>
            <ul>
                <li><b>Super Administrator</b> — সব কিছু।</li>
                <li><b>Site Manager</b> — নিজের সাইট, রিপোর্ট, অনুমোদন।</li>
                <li><b>Site Office Admin</b> — ইস্যু কনফার্ম, সাবকন্ট্রাক্টর সার্টিফিকেট অনুমোদন।</li>
                <li><b>Inventory Manager</b> — স্টক, ট্রান্সফার।</li>
                <li><b>HR/Attendance Officer</b> — শ্রমিক, হাজিরা, পেরোল।</li>
                <li><b>Supervisor</b> — দৈনিক আপডেট, ছবি।</li>
                <li><b>Reporting User</b> — শুধু রিপোর্ট দেখা/এক্সপোর্ট।</li>
            </ul>
            <div class="note">কোনো ব্যবহারকারী কোনো মেনু না দেখলে বুঝতে হবে তার role-এ সেই অনুমতি নেই।</div>
        </section>

        <section class="card" id="print">
            <h2>১৮. প্রিন্ট, সিগনেচার ও ডিজিটাল আর্কাইভ</h2>
            <p><b>কী:</b> পারচেজ, ইস্যু, ইকুইপমেন্ট, সাবকন্ট্রাক্টর সার্টিফিকেট ইত্যাদি নথি প্রিন্ট, অনলাইন অনুমোদন ও আর্কাইভ।</p>
            <p>প্রতিটি প্রিন্টে থাকে: কোম্পানির নাম, সাইট, ডকুমেন্ট নম্বর, বিস্তারিত, অনুমোদনের ইতিহাস, স্বাক্ষরের ঘর, প্রিন্ট তারিখ। চূড়ান্ত নথি আর্কাইভে জমা থাকে ও খোঁজা যায়।</p>
        </section>

        <footer>
            CapitalIcon Construction ERP · বাংলা ব্যবহার নির্দেশিকা · সর্বশেষ হালনাগাদ {{ now()->format('d M Y') }}
        </footer>
    </main>
</div>
</body>
</html>
