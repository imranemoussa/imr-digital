<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>@yield('title') | IMR Digital</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@500&family=Poppins:wght@500;600&display=swap">
    <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
</head>
<body>
    <main class="error-page">
        <div>
            <a href="{{ url('/') }}" aria-label="Accueil"><x-logo variant="light" layout="stacked" /></a>
            <p class="error-page__code">@yield('code')</p>
            <h1>@yield('title')</h1>
            <p>@yield('message')</p>
            @hasSection('actions')
                @yield('actions')
            @else
                <a href="{{ url('/') }}" class="btn btn--primary">Retour à l'accueil<x-glyph name="arrow-right" /></a>
            @endif
        </div>
    </main>
</body>
</html>
