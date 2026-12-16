@php
    $site = config('site');
    $pageTitle = ($seo['title'] ?? $site['name']).' | '.$site['name'];
    $metaDescription = $seo['description'] ?? $site['description'];
    $canonical = $seo['canonical'] ?? url()->current();
    $ogImage = asset('images/og-default.png');
@endphp
<!DOCTYPE html>
<html lang="fr-BE" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $metaDescription }}">
    <meta name="robots" content="{{ $seo['robots'] ?? 'index, follow, max-image-preview:large' }}">
    <meta name="theme-color" content="#0A2C55">
    <link rel="canonical" href="{{ $canonical }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    <meta property="og:locale" content="fr_BE">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $site['name'] }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:url" content="{{ $canonical }}">
    <meta property="og:image" content="{{ $ogImage }}">
    <meta name="twitter:card" content="summary_large_image">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @foreach ($schemas ?? [] as $schema)
        <script type="application/ld+json">{!! \App\Support\Schema::toJson($schema) !!}</script>
    @endforeach
</head>
<body class="flex min-h-full flex-col pb-20 md:pb-0">
    <a href="#contenu" class="sr-only focus:not-sr-only focus:fixed focus:top-2 focus:left-2 focus:z-[60] focus:rounded-lg focus:bg-white focus:px-4 focus:py-2 focus:font-bold focus:text-navy">Aller au contenu</a>

    @include('partials.topbar')
    @include('partials.header')

    <main id="contenu" class="flex-1">
        @yield('content')
    </main>

    @include('partials.footer')
    @include('partials.call-bar')
    @include('partials.whatsapp-float')
</body>
</html>
