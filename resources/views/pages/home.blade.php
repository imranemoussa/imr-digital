@extends('layouts.app')

@section('header', 'dark')

@php
    // Aucun chiffre par défaut : seuls ceux saisis dans l'administration s'affichent.
    $stats = setting('home_stats', []);
@endphp

@section('content')
    {{-- Accroche --}}
    <section class="hero">
        <div class="container hero__grid">
            <div>
                @php
                    $heroTitle = e(setting('hero_title', 'Vos outils de travail et votre image, faits à Niamey'));
                    $highlight = e(setting('hero_highlight', 'faits à Niamey'));
                    if ($highlight !== '') {
                        $heroTitle = preg_replace('/'.preg_quote($highlight, '/').'/u', '<span class="text-gradient">'.$highlight.'</span>', $heroTitle, 1);
                    }
                @endphp
                <h1 class="display reveal">{!! $heroTitle !!}</h1>
                <p class="lead reveal" data-delay="1">{{ setting('hero_subtitle', 'Logiciels de gestion, sites web, applications mobiles, vidéos publicitaires et affiches.') }}</p>
                <div class="actions reveal" data-delay="2">
                    <a href="#contact" class="btn btn--primary btn--lg">Demander un devis<x-glyph name="arrow-right" /></a>
                    <a href="#realisations" class="btn btn--ghost-light btn--lg">Voir ce qu'on fait</a>
                </div>
            </div>

            <div class="suite reveal" data-delay="2">
                @foreach ($products as $product)
                    <a href="{{ $product->url() }}" class="suite__item">
                        <x-product-mark :product="$product" />
                        <strong>{{ $product->name }}</strong>
                        <span>{{ $product->category }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Qui nous sommes --}}
    <section class="section section--tight">
        <div class="container container--narrow section-head--center">
            <p class="eyebrow">Qui nous sommes</p>
            <h2 class="h2 mt-1">On code, on filme, on dessine</h2>
            <p class="lead mt-1">IMR Digital est une équipe de Niamey. Nous écrivons nos propres logiciels, nous construisons les sites et les applications de nos clients, et nous faisons leurs vidéos et leurs affiches.</p>
        </div>
    </section>

    <x-ceo-word />

    <x-clients-marquee :clients="$clients" />

    {{-- Logiciels --}}
    <section class="section section--surface" id="realisations">
        <div class="container">
            <div class="section-head">
                <p class="eyebrow">Nos logiciels</p>
                <h2 class="h2">Faits par nous, pour le travail d'ici</h2>
            </div>
            <div class="products-grid">
                @foreach ($products as $product)
                    @include('partials.product-card', ['product' => $product, 'delay' => $loop->index % 2])
                @endforeach
            </div>
        </div>
    </section>

    {{-- Flyers et motion design --}}
    <section class="section section--dark" id="creations">
        <div class="container">
            <div class="section-head">
                <p class="eyebrow" style="color: var(--green-300)">Flyers & motion design</p>
                <h2 class="h2">Votre publicité, en image et en mouvement</h2>
                <p class="lead">Affiches, flyers et animations pour les réseaux sociaux. Voici quelques exemples de styles.</p>
            </div>
            <div class="flyers">
                <div class="motion" role="img" aria-label="Exemple d'animation motion design">
                    <i class="motion__disc"></i><i class="motion__ring"></i><i class="motion__bar"></i>
                    <p><span>Votre</span><span>marque</span><span>bouge.</span></p>
                </div>
                @foreach (['restaurant' => 'Restauration', 'boutique' => 'Mode', 'formation' => 'Formation', 'concert' => 'Événement', 'promo' => 'Promotion'] as $file => $label)
                    <figure class="reveal">
                        <img src="{{ asset('assets/images/flyers/'.$file.'.webp') }}" alt="Exemple de flyer : {{ mb_strtolower($label) }}" width="900" height="1272" loading="lazy">
                        <figcaption>{{ $label }}</figcaption>
                    </figure>
                @endforeach
            </div>
            <div class="actions mt-3">
                <a href="#contact" class="btn btn--accent">Commander un visuel<x-glyph name="arrow-right" /></a>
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
                        <h2 class="h2">Ce qu'on peut faire pour vous</h2>
                    </div>
                    <a href="{{ route('services') }}" class="btn btn--outline">Le détail<x-glyph name="arrow-right" /></a>
                </div>
                <div class="grid grid--3">
                    @foreach ($services as $service)
                        <article class="feature service-card reveal" data-delay="{{ $loop->index % 3 }}">
                            <h3>{{ $service->title }}</h3>
                            <p>{{ $service->summary }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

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

    {{-- Chiffres --}}
    @if ($stats)
        <section class="section section--tight">
            <div class="container">
                <div class="stats-band reveal">
                    @foreach ($stats as $stat)
                        <div class="stats-band__item">
                            <span class="stats-band__value"><span data-count="{{ $stat['value'] }}">{{ $stat['value'] }}</span><em>{{ $stat['suffix'] ?? '' }}</em></span>
                            <span class="stats-band__label">{{ $stat['label'] }}</span>
                        </div>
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

    {{-- Contact --}}
    <section class="section" id="contact">
        <div class="container container--narrow">
            <div class="section-head section-head--center">
                <p class="eyebrow">Contact</p>
                <h2 class="h2">Vous avez un projet ?</h2>
                <p class="lead">Dites-nous ce qu'il vous faut, même en deux lignes.</p>
            </div>
            @include('partials.contact-form')
        </div>
    </section>
@endsection
