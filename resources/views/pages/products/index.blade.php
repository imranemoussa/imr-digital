@extends('layouts.app')

@section('header', 'dark')

@section('content')
    <x-page-hero
        eyebrow="Nos logiciels"
        title="Des logiciels de gestion conçus pour durer"
        lead="Chaque logiciel IMR Digital répond à un métier précis, avec la même promesse : simple à prendre en main, robuste au quotidien, accompagné par une équipe proche de vous."
        :crumbs="['Logiciels' => null]"
    />

    <section class="section">
        <div class="container">
            <div class="products-grid">
                @foreach ($products as $product)
                    @include('partials.product-card', ['product' => $product, 'delay' => $loop->index % 2])
                @endforeach
            </div>
        </div>
    </section>

    <section class="section section--surface">
        <div class="container">
            <div class="section-head section-head--center">
                <p class="eyebrow">Le socle commun</p>
                <h2 class="h2">Ce que vous retrouvez dans tous nos logiciels</h2>
            </div>
            <div class="grid grid--4">
                @foreach ([
                    ['icon' => 'cloud', 'title' => 'Cloud ou sur site', 'text' => 'Hébergé par IMR Digital ou installé sur votre infrastructure.'],
                    ['icon' => 'smartphone', 'title' => 'Web & mobile', 'text' => 'Accessible depuis un navigateur, une tablette ou un smartphone.'],
                    ['icon' => 'lock', 'title' => 'Droits & audit', 'text' => 'Rôles personnalisables et traçabilité complète des actions.'],
                    ['icon' => 'refresh', 'title' => 'Mises à jour incluses', 'text' => 'Nouvelles fonctionnalités et correctifs livrés en continu.'],
                ] as $item)
                    <div class="feature reveal" data-delay="{{ $loop->index }}">
                        <h3>{{ $item['title'] }}</h3>
                        <p>{{ $item['text'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <x-clients-marquee :clients="$clients" />

    <x-cta-band title="Vous hésitez entre plusieurs solutions ?" text="Décrivez-nous votre activité : nous vous orientons vers le logiciel — ou la combinaison — la plus adaptée." />
@endsection
