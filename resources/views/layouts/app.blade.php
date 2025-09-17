<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    @include('layouts.includes.head')
</head>

<body class="bg-white dark:bg-ceama-dark h-full">
    <div class="flex flex-col min-h-screen">
        <header>
            @include('layouts.includes.header')
        </header>

        <main id="main" class="flex-1 min-h-0 h-full">
            @yield('content')
        </main>

        <footer class="mt-auto">
            @include('layouts.includes.footer')
        </footer>
    </div>

    @stack('scripts')
</body>

</html>
