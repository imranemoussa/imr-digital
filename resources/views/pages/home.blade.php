@extends('layouts.app')

@section('header', 'dark')
@section('body_class', 'home')

@push('head')
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Kalam:wght@400;700&display=swap">
    <link rel="stylesheet" href="{{ asset_versioned('assets/css/home.css') }}">
@endpush

@php
    // Aucun chiffre par défaut : seuls ceux saisis dans l'administration s'affichent.
    $stats = setting('home_stats', []);
@endphp

@section('content')
    <x-hero-cahier :products="$products" />

    <x-clients-marquee :clients="$clients" />

    {{-- Logiciels : un panneau par produit, à sa couleur --}}
    <section class="section suite-section" id="logiciels">
        <div class="container">
            <h2 class="statement">Cinq logiciels, chacun fait pour un métier.</h2>
            <div class="apps">
                @foreach ($products as $product)
                    <article @class(['app-panel', 'app-panel--visual' => $product->hero_image]) style="--c: {{ $product->color }}">
                        <div class="app-panel__text">
                            <p class="app-panel__name"><x-product-mark :product="$product" size="sm" /><span><strong>{{ $product->name }}</strong>{{ $product->category }}</span></p>
                            <h3>{{ typo($product->hero_title) }}</h3>
                            <p class="app-panel__lead">{{ typo($product->tagline) }}</p>
                            <a href="{{ $product->url() }}" class="app-panel__link">Découvrir {{ $product->name }}</a>
                            @unless ($product->hero_image)
                                <ul class="app-panel__features">
                                    @foreach (collect($product->features)->take(6) as $feature)<li>{{ $feature['title'] ?? '' }}</li>@endforeach
                                </ul>
                            @endunless
                        </div>
                        <x-product-visual :product="$product" class="app-panel__visual" />
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Services : un index, pas huit cartes --}}
    @if ($services->isNotEmpty())
        <section class="section">
            <div class="container index-split">
                <div class="index-split__head">
                    <h2 class="statement">Quand le logiciel n'existe pas, nous le construisons.</h2>
                    <p class="lead">De la conception à l'hébergement, la même équipe suit votre projet.</p>
                    <a href="{{ route('contact') }}" class="btn btn--primary">Parler de votre projet</a>
                </div>
                <ul class="index-list">
                    @foreach ($services as $service)
                        <li><h3>{{ $service->title }}</h3><p>{{ $service->summary }}</p></li>
                    @endforeach
                </ul>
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
                        <x-testimonial-card :testimonial="$testimonial" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Chiffres --}}
    @if ($stats)
        <section class="section section--tight">
            <div class="container">
                <div class="stats-band">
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
                        <x-post-card :post="$post" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <x-cta-band title="Voyez-le fonctionner sur votre activité" text="Une démonstration en ligne ou dans vos locaux, avec vos cas réels." />
@endsection
