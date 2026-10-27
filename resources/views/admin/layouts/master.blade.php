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

<body>

    <div class="grid grid-cols-12">
        @if (!View::hasSection('hide_sidebar'))
            @include('admin.layouts.sidebar')
        @endif

        <div class="page__body-wrapper  main-content col-span-10 absolute right-0 w-[calc(100%-307px)]">
            @auth
                @include('admin.layouts.includes.required-message')
            @endauth

            @if (!View::hasSection('hide_header'))
                @include('admin.layouts.header')
            @endif

            @yield('content')
        </div>
        
        <div class="backdrop"></div>
    </div>

    @include('admin.layouts.includes.script')
</body>

</html>
