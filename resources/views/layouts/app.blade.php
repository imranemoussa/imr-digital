<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <script>document.documentElement.classList.add('js')</script>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ seo()->getTitle() }}</title>
    <meta name="description" content="{{ seo()->getDescription() }}">
    <link rel="canonical" href="{{ url()->current() }}">

    <meta property="og:site_name" content="{{ config('company.name') }}">
    <meta property="og:type" content="{{ seo()->getType() }}">
    <meta property="og:title" content="{{ seo()->getTitle() }}">
    <meta property="og:description" content="{{ seo()->getDescription() }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ seo()->getImage() }}">
    <meta property="og:locale" content="fr_FR">
    <meta name="twitter:card" content="summary_large_image">

    <meta name="theme-color" content="#124a35">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('icon-192.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@500;600&family=Poppins:wght@500;600;700&display=swap">
    <link rel="stylesheet" href="{{ asset_versioned('assets/css/app.css') }}">
    <link rel="stylesheet" href="{{ asset_versioned('assets/css/brand.css') }}">

    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => config('company.name'),
            'legalName' => config('company.legal_name'),
            'url' => route('home'),
            'logo' => asset('assets/images/brand/logo-dark.png'),
            'email' => company('email'),
            'telephone' => company('phone'),
            'address' => company('address'),
            'sameAs' => array_values(array_filter([setting('social_linkedin'), setting('social_facebook'), setting('social_x'), setting('social_youtube')])),
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}
    </script>
    @stack('head')
</head>
<body class="@yield('body_class')">
    <a class="skip-link" href="#main">Aller au contenu</a>

    @include('partials.header', ['dark' => $__env->yieldContent('header') === 'dark'])

    <main id="main" tabindex="-1">
        @yield('content')
    </main>

    @include('partials.footer')

    <script src="{{ asset_versioned('assets/js/app.js') }}" defer></script>
    @stack('scripts')
</body>
</html>
