<meta charset="UTF-8">
<meta http-equiv="X-UA-Compatible" content="ie=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description" content="@yield('description')">

<meta name="robots" content="index, follow">
<meta name="author" content="Ceamazon">
<meta name="keywords" content="@yield('keywords', 'Eficiência Energética, Amazônia')">
<link rel="canonical" href="{{ url()->current() }}">

<link rel="icon" type="image/png" href="{{ asset('images/icons/favicon-96x96.png') }}" sizes="96x96" />
<link rel="icon" type="image/svg+xml" href="{{ asset('images/icons/favicon.svg') }}" />
<link rel="shortcut icon" href="{{ asset('images/icons/favicon.ico') }}" />
<link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/icons/apple-touch-icon.png') }}" />
<meta name="apple-mobile-web-app-title" content="Ceamazon" />
<link rel="manifest" href="{{ asset('site.webmanifest') }}" />

<!-- Open Graph (Facebook, LinkedIn) -->
<meta property="og:title" content="@yield('title')">
<meta property="og:description" content="@yield('description')">
<meta property="og:image" content="@yield('social-image', asset('images/social-media/ceamazon.jpg'))">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:type" content="website">

<!-- Twitter Card -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:url" content="{{ url()->current() }}">
<meta name="twitter:title" content="@yield('title')">
<meta name="twitter:description" content="@yield('description')">
<meta name="twitter:image" content="@yield('social-image', asset('images/social-media/ceamazon.jpg'))">

<!-- JSON-LD Schema -->
<script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "Organization",
      "name": "Ceamazon",
      "url": "{{ url('/') }}",
      "logo": "{{ asset('images/social-media/logo-ceamazon-preta.png') }}"
    }
</script>

<title>@yield('title')</title>
@vite(['resources/css/app.css', 'resources/js/app.js'])
@stack('style')
@stack('head')
