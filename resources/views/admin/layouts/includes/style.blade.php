    <script>
        (function() {
            try {
                var isCollapsed = localStorage.getItem('sidebar-collapsed') === 'true';
                if (isCollapsed && window.innerWidth >= 992) {
                    document.documentElement.classList.add('sidebar-collapsed');
                }
            } catch (e) {}
        })();
    </script>

    <!-- google fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&display=swap"
        rel="stylesheet">

    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="{{ asset('admin/css/sweetalert2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/css/custom_sweetalert.css') }}">

    <!-- fav icon -->
    @php
        $favVer = file_exists(public_path('favicon.png')) ? filemtime(public_path('favicon.png')) : time();
        $favUrl = ($generalSetting && $generalSetting->favicon_id && $generalSetting->faviconMedia)
            ? $generalSetting->favicon
            : asset('favicon.png');
    @endphp
    <link rel="icon" type="image/png" href="{{ $favUrl }}?v={{ $favVer }}">
    <link rel="shortcut icon" type="image/png" href="{{ $favUrl }}?v={{ $favVer }}">

    {{-- PWA: manifest, icons, theme-color, service-worker registration --}}
    @include('admin.layouts.includes.pwa')

    {{-- Vite dev client + app assets (enables HMR / auto refresh in local development) --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- custom css -->
    <link rel="stylesheet" href="{{ asset('admin/css/log-in.css') }}?v={{ rand(1000, 9999) }}">

    <link rel="stylesheet" href="{{ asset('admin/css/pricing.css') }}?v={{ rand(1000, 9999) }}">

    <link rel="stylesheet" href="{{ asset('admin/css/sidebar.css') }}?v={{ rand(1000, 9999) }}">

    <link rel="stylesheet" href="{{ asset('admin/css/style.css') }}?v={{ rand(1000, 9999) }}">

    <link rel="stylesheet" href="{{ asset('admin/css/responsive.css') }}?v={{ rand(1000, 9999) }}">

    <link rel="stylesheet" href="{{ asset('admin/css/submenu.css') }}?v={{ rand(1000, 9999) }}">

    {{-- DataTables --}}
    <link rel="stylesheet" href="{{ asset('admin/css/datatable.css') }}?v={{ rand(1000, 9999) }}">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">

    {{-- Select2 --}}
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    {!! ToastMagic::styles() !!}

    <style>
        .sidebar-search-match {
            background: #fef3c7 !important;
            color: #b45309 !important;
            font-weight: 600;
        }

        .sidebar-search-match span,
        .sidebar-search-match i {
            color: inherit !important;
        }

        .sidebar-search-match img {
            filter: sepia(1) saturate(6) hue-rotate(10deg) brightness(1.05) contrast(1);
        }

        .sidebar-search-hidden {
            display: none !important;
        }

        .sidebar-search-group-hidden {
            display: none !important;
        }
    </style>

    <script>
        (function() {
            if (document.documentElement.classList.contains('sidebar-collapsed')) {
                document.body.classList.add('sidebar-collapsed');
            }
        })();
    </script>
