<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Primary SEO -->
    <title>{{ $title ?? 'Brilliant | Crafted For Modern Professionals' }}</title>
    <meta name="description" content="{{ $description ?? 'Brilliant — Premium business clothing designed for professionals who value confidence, comfort, and timeless elegance.' }}">
    <meta name="keywords" content="Brilliant, Fashion, Premium, Luxury, Editorial, Business wear, Suits, Blazer, Tailoring, Atelier">
    <meta name="author" content="Brilliant Atelier">
    <meta name="robots" content="index, follow">

    <!-- Canonical -->
    <link rel="canonical" href="{{ url()->current() }}">

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="{{ $title ?? 'Brilliant | Crafted For Modern Professionals' }}">
    <meta property="og:description" content="{{ $description ?? 'Brilliant — Premium business clothing designed for professionals who value confidence, comfort, and timeless elegance.' }}">
    <meta property="og:image" content="{{ asset('images/hero_fashion.jpg') }}">
    <meta property="og:site_name" content="Brilliant Atelier">
    <meta property="og:locale" content="en_US">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $title ?? 'Brilliant | Crafted For Modern Professionals' }}">
    <meta name="twitter:description" content="{{ $description ?? 'Brilliant — Premium business clothing designed for professionals who value confidence, comfort, and timeless elegance.' }}">
    <meta name="twitter:image" content="{{ asset('images/hero_fashion.jpg') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased min-h-full flex flex-col bg-brand-bg text-brand-text font-sans overflow-x-hidden selection:bg-brand-primary selection:text-white" x-data="{ mobileMenuOpen: false }">

    <!-- Sticky Navbar -->
    <x-navbar />

    <!-- Main Content -->
    <main class="flex-grow">
        {{ $slot }}
    </main>

    <!-- Footer -->
    <x-footer />

</body>
</html>

