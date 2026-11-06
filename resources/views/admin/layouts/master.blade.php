<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title')</title>

    @include('admin.layouts.includes.style')

    @stack('styles')

</head>

<body class="bg-slate-50 font-sans antialiased text-slate-800 selection:bg-blue-600 selection:text-white">

    <div class="app-layout min-h-screen relative flex">
        @if (!View::hasSection('hide_sidebar'))
            @include('admin.layouts.sidebar')
        @endif

        <div class="page__body-wrapper main-content flex flex-col flex-1 min-w-0 min-h-screen">
            @auth
                @include('admin.layouts.includes.required-message')
            @endauth

            @if (!View::hasSection('hide_header'))
                @include('admin.layouts.header')
            @endif

            <main class="flex-1 w-full min-w-0">
                @yield('content')
            </main>
        </div>
        
        <div class="backdrop"></div>
    </div>

    @include('admin.layouts.includes.script')
</body>

</html>
