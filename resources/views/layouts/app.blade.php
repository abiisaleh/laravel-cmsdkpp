<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#1B4332">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>DKPP Kota Jayapura</title>
    <meta name="description" content="@yield('meta_description', 'Portal resmi Dinas Ketahanan Pangan dan Pertanian Kota Jayapura.')">
    <link rel="icon" type="image/png" sizes="64x64" href="{{ asset('images/favicon-64.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/apple-touch-icon.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="min-h-screen bg-sand font-sans text-charcoal antialiased">
    <x-navbar />

    <main id="konten-utama">
        @yield('content')
    </main>

    <x-footer />

    @stack('scripts')
</body>
</html>
