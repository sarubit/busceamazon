<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="@yield('description')">

    <link rel="icon" type="image/png" href="{{ asset('images/icons/favicon-96x96.png') }}" sizes="96x96" />
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/icons/favicon.svg') }}" />
    <link rel="shortcut icon" href="{{ asset('images/icons/favicon.ico') }}" />
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/icons/apple-touch-icon.png') }}" />
    <meta name="apple-mobile-web-app-title" content="Ceamazon" />
    <link rel="manifest" href="{{ asset('site.webmanifest') }}" />
    <meta name="robots" content="noindex, nofollow">

    <title>@yield('title')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('style')
</head>

<body>

    <header>
        @include('admin.layouts.sidebar')
    </header>

    <main>
        @isset($slot)
            {{ $slot }}
        @else
            @yield('content')
        @endisset
    </main>

    <footer>

    </footer>

    @stack('scripts')
    <x-alert />
</body>

</html>
