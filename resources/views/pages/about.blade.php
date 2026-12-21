@extends('layouts.app')

@section('header', 'dark')

@section('content')
    <x-page-hero
        eyebrow="À propos"
        title="Nous construisons les outils numériques des organisations africaines"
        lead="IMR Digital est un éditeur de logiciels et une agence digitale. Notre mission : rendre la gestion simple, fiable et accessible, partout."
        :crumbs="['À propos' => null]"
    />

    <section class="section">
        <div class="container">
            <div class="split">
                <div>
                    <p class="eyebrow">Notre histoire</p>
                    <h2 class="h2 mt-1">{{ setting('about_title', 'Du projet sur mesure à l\'édition de logiciels') }}</h2>
                    <div class="prose mt-2">
                        @foreach (preg_split('/\n\s*\n/', setting('about_text', "IMR Digital est une équipe de Niamey. Nous écrivons nos propres logiciels : GESKO pour les boutiques, Distri pour ceux qui produisent et distribuent, Rapido pour interroger ses chiffres en français.\n\nNous faisons aussi des sites web, des applications mobiles, des vidéos publicitaires et des affiches.")) as $paragraph)
                            <p>{{ $paragraph }}</p>
                        @endforeach
                    </div>
                </div>
                <div class="overview__card reveal" style="text-align: center">
                    <x-logo layout="stacked" style="max-width: 280px; margin: 0 auto" />
                </div>
            </div>
        </div>
    </section>

    <x-ceo-word />

    <section class="section section--surface">
        <div class="container">
            <div class="section-head section-head--center">
                <p class="eyebrow">Nos valeurs</p>
                <h2 class="h2">Ce qui guide notre travail</h2>
            </div>
            <div class="grid grid--4">
                @foreach ([
                    ['icon' => 'target', 'title' => 'Utilité', 'text' => 'Chaque fonctionnalité doit résoudre un vrai problème de nos utilisateurs.'],
                    ['icon' => 'shield-check', 'title' => 'Fiabilité', 'text' => 'Vos données et votre activité méritent des outils robustes et sécurisés.'],
                    ['icon' => 'handshake', 'title' => 'Proximité', 'text' => 'Nous connaissons nos clients et restons joignables, simplement.'],
                    ['icon' => 'trending-up', 'title' => 'Amélioration continue', 'text' => 'Nos logiciels progressent chaque mois grâce à vos retours.'],
                ] as $value)
                    <div class="feature reveal" data-delay="{{ $loop->index }}">
                        <h3>{{ $value['title'] }}</h3>
                        <p>{{ $value['text'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="section-head section-head--center">
                <p class="eyebrow">Ce que nous faisons</p>
                <h2 class="h2">Web · Mobile · Solutions</h2>
            </div>
            <div class="grid grid--4">
                @foreach ($products as $product)
                    <a href="{{ $product->url() }}" class="feature reveal" data-delay="{{ $loop->index }}">
                        <x-product-mark :product="$product" style="margin-bottom: 18px" />
                        <h3>{{ $product->name }}</h3>
                        <p>{{ $product->category }}</p>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <x-clients-marquee :clients="$clients" />

    <x-cta-band title="Travaillons ensemble" text="Que vous cherchiez un logiciel prêt à l'emploi ou une solution sur mesure, parlons-en." />
@endsection
