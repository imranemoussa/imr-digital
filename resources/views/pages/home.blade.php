@extends('layouts.app')

@section('header', 'dark')

@php
    $stats = setting('home_stats', [
        ['value' => '150', 'suffix' => '+', 'label' => 'Organisations clientes'],
        ['value' => '4', 'suffix' => '', 'label' => 'Logiciels édités'],
        ['value' => '99.9', 'suffix' => ' %', 'label' => 'Disponibilité de nos plateformes'],
        ['value' => '24', 'suffix' => ' h', 'label' => 'Délai de réponse du support'],
    ]);
    $values = [
        ['icon' => 'wifi-off', 'title' => 'Pensé pour le terrain', 'text' => 'Mode hors ligne, faible consommation de données et paiement mobile : nos logiciels fonctionnent là où vous travaillez.'],
        ['icon' => 'cloud', 'title' => 'Cloud ou sur site', 'text' => 'Hébergement sécurisé chez nous, ou installation sur vos propres serveurs : vous gardez la maîtrise de vos données.'],
        ['icon' => 'shield-check', 'title' => 'Sécurité de niveau entreprise', 'text' => 'Chiffrement, droits d\'accès fins, journal d\'audit et sauvegardes quotidiennes automatisées.'],
        ['icon' => 'headset', 'title' => 'Support local et réactif', 'text' => 'Une équipe qui parle votre langue, sur votre fuseau horaire, joignable par téléphone, e-mail et WhatsApp.'],
        ['icon' => 'plug', 'title' => 'Ouvert et intégrable', 'text' => 'API documentée et connecteurs : comptabilité, mobile money, messagerie SMS, outils métiers existants.'],
        ['icon' => 'rocket', 'title' => 'Déploiement accompagné', 'text' => 'Paramétrage, reprise de données et formation de vos équipes : vous êtes opérationnels en quelques semaines.'],
    ];
    $process = [
        ['title' => 'Écoute & cadrage', 'text' => 'Nous analysons vos processus, vos contraintes et vos objectifs pour définir la bonne solution.'],
        ['title' => 'Paramétrage', 'text' => 'Le logiciel est configuré à votre image : structure, droits, documents, flux de validation.'],
        ['title' => 'Formation', 'text' => 'Vos équipes sont formées sur site ou à distance, avec des supports adaptés à chaque profil.'],
        ['title' => 'Suivi & évolutions', 'text' => 'Support, mises à jour régulières et accompagnement dans la durée : nous grandissons avec vous.'],
    ];
@endphp

@section('content')
    {{-- Hero --}}
    <section class="hero">
        <div class="container hero__grid">
            <div>
                <a href="{{ route('products.index') }}" class="hero__badge reveal"><b>{{ setting('hero_badge', 'Nouveau') }}</b>{{ setting('hero_badge_text', 'Découvrez la suite logicielle IMR Digital') }}<x-glyph name="arrow-right" /></a>
                @php
                    $heroTitle = e(setting('hero_title', 'Des logiciels qui font avancer votre organisation'));
                    $highlight = e(setting('hero_highlight', 'avancer'));
                    if ($highlight !== '') {
                        $heroTitle = preg_replace('/'.preg_quote($highlight, '/').'/u', '<span class="text-gradient">'.$highlight.'</span>', $heroTitle, 1);
                    }
                @endphp
                <h1 class="display reveal" data-delay="1">{!! $heroTitle !!}</h1>
                <p class="lead reveal" data-delay="2">{{ setting('hero_subtitle', 'IMR Digital conçoit des logiciels de gestion robustes — documents, ventes, écoles, distribution — et développe vos solutions web et mobiles sur mesure.') }}</p>
                <div class="actions reveal" data-delay="3">
                    <a href="{{ route('products.index') }}" class="btn btn--primary btn--lg">Découvrir nos logiciels<x-glyph name="arrow-right" /></a>
                    <a href="{{ route('demo') }}" class="btn btn--ghost-light btn--lg">Demander une démo</a>
                </div>
                <div class="hero__trust reveal" data-delay="3">
                    @foreach (array_slice($stats, 0, 3) as $stat)
                        <div><strong><span data-count="{{ $stat['value'] }}">{{ $stat['value'] }}</span>{{ $stat['suffix'] ?? '' }}</strong><span>{{ $stat['label'] }}</span></div>
                    @endforeach
                </div>
            </div>

            <div class="suite reveal" data-delay="2">
                @foreach ($products as $product)
                    <a href="{{ $product->url() }}" class="suite__item">
                        <x-product-mark :product="$product" />
                        <strong>{{ $product->name }}</strong>
                        <span>{{ $product->category }}</span>
                        @if ($product->latestRelease)<span class="version-pill">v{{ $product->latestRelease->version }}</span>@endif
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <x-clients-marquee :clients="$clients" />

    {{-- Logiciels --}}
    <section class="section" id="logiciels">
        <div class="container">
            <div class="section-head section-head--split">
                <div>
                    <p class="eyebrow">Nos logiciels</p>
                    <h2 class="h2">Une suite complète pour piloter votre activité</h2>
                    <p class="lead">Quatre logiciels spécialisés, conçus pour fonctionner seuls ou ensemble, avec la même exigence de simplicité et de fiabilité.</p>
                </div>
                <a href="{{ route('products.index') }}" class="btn btn--outline">Comparer les logiciels<x-glyph name="arrow-right" /></a>
            </div>

            <div class="products-grid">
                @foreach ($products as $product)
                    @include('partials.product-card', ['product' => $product, 'delay' => $loop->index % 2])
                @endforeach
            </div>
        </div>
    </section>

    {{-- Pourquoi IMR --}}
    <section class="section section--dark">
        <div class="container">
            <div class="section-head section-head--center">
                <p class="eyebrow" style="color: var(--green-300)">Pourquoi IMR Digital</p>
                <h2 class="h2">La technologie au service de votre réalité</h2>
                <p class="lead">Nous construisons des outils qui tiennent compte des contraintes réelles des organisations : connectivité, mobilité, réglementation, budget.</p>
            </div>
            <div class="grid grid--3">
                @foreach ($values as $value)
                    <div class="feature reveal" data-delay="{{ $loop->index % 3 }}">
                        <h3>{{ $value['title'] }}</h3>
                        <p>{{ $value['text'] }}</p>
                    </div>
                @endforeach
            </div>
            <div class="stats-band mt-4 reveal">
                @foreach ($stats as $stat)
                    <div class="stats-band__item">
                        <span class="stats-band__value"><span data-count="{{ $stat['value'] }}">{{ $stat['value'] }}</span><em>{{ $stat['suffix'] ?? '' }}</em></span>
                        <span class="stats-band__label">{{ $stat['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Services --}}
    @if ($services->isNotEmpty())
        <section class="section">
            <div class="container">
                <div class="section-head section-head--split">
                    <div>
                        <p class="eyebrow">Services</p>
                        <h2 class="h2">Au-delà de nos logiciels, vos projets digitaux</h2>
                        <p class="lead">Sites web, applications mobiles, plateformes métiers : notre équipe conçoit et développe les solutions dont vous avez besoin.</p>
                    </div>
                    <a href="{{ route('services') }}" class="btn btn--outline">Tous nos services<x-glyph name="arrow-right" /></a>
                </div>
                <div class="grid grid--3">
                    @foreach ($services->take(6) as $service)
                        <article class="feature service-card reveal" data-delay="{{ $loop->index % 3 }}">
                            <h3>{{ $service->title }}</h3>
                            <p>{{ $service->summary }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Méthode --}}
    <section class="section section--surface">
        <div class="container">
            <div class="split split--top">
                <div class="section-head" style="margin-bottom: 0">
                    <p class="eyebrow">Notre méthode</p>
                    <h2 class="h2">De la première rencontre à l'adoption complète</h2>
                    <p class="lead">Un logiciel n'a de valeur que s'il est utilisé. C'est pourquoi nous vous accompagnons à chaque étape, bien après la mise en service.</p>
                    <div class="actions mt-3">
                        <a href="{{ route('demo') }}" class="btn btn--dark">Parler à un expert<x-glyph name="arrow-right" /></a>
                    </div>
                </div>
                <div class="steps" style="grid-template-columns: repeat(2, minmax(0, 1fr)); row-gap: 40px">
                    @foreach ($process as $step)
                        <div class="step reveal" data-delay="{{ $loop->index % 2 }}">
                            <h3>{{ $step['title'] }}</h3>
                            <p>{{ $step['text'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Témoignages --}}
    @if ($testimonials->isNotEmpty())
        <section class="section">
            <div class="container">
                <div class="section-head section-head--center">
                    <p class="eyebrow">Témoignages</p>
                    <h2 class="h2">Ils en parlent mieux que nous</h2>
                </div>
                <div class="grid grid--3">
                    @foreach ($testimonials->take(3) as $testimonial)
                        <x-testimonial-card :testimonial="$testimonial" class="reveal" data-delay="{{ $loop->index }}" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Blog --}}
    @if ($posts->isNotEmpty())
        <section class="section section--surface">
            <div class="container">
                <div class="section-head section-head--split">
                    <div>
                        <p class="eyebrow">Blog & actualités</p>
                        <h2 class="h2">Les dernières nouvelles</h2>
                    </div>
                    <a href="{{ route('blog.index') }}" class="btn btn--outline">Voir tous les articles<x-glyph name="arrow-right" /></a>
                </div>
                <div class="grid grid--3">
                    @foreach ($posts as $post)
                        <x-post-card :post="$post" class="reveal" data-delay="{{ $loop->index }}" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <x-cta-band />
@endsection
