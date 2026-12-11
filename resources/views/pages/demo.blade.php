@extends('layouts.app')

@section('header', 'dark')

@section('content')
    <x-page-hero
        eyebrow="Démonstration"
        title="Découvrez nos logiciels en action"
        lead="Réservez une démonstration personnalisée de 30 minutes avec un expert IMR Digital, en ligne ou dans vos locaux."
        :crumbs="['Demander une démo' => null]"
    />

    <section class="section">
        <div class="container">
            <div class="split split--top">
                <div>
                    <h2 class="h3">Au programme de votre démo</h2>
                    <ul class="checklist mt-2">
                        @foreach ([
                            ['title' => 'Comprendre votre contexte', 'text' => 'Votre activité, vos processus et vos contraintes actuelles.'],
                            ['title' => 'Voir le logiciel appliqué à votre métier', 'text' => 'Une présentation ciblée sur les fonctionnalités qui comptent pour vous.'],
                            ['title' => 'Répondre à vos questions', 'text' => 'Hébergement, sécurité, reprise de données, formation, délais.'],
                            ['title' => 'Recevoir une proposition', 'text' => 'Une offre claire et adaptée, sans engagement.'],
                        ] as $point)
                            <li><span class="checklist__icon"><x-glyph name="check" stroke="2.5" /></span><div><strong>{{ $point['title'] }}</strong><p>{{ $point['text'] }}</p></div></li>
                        @endforeach
                    </ul>

                    <div class="grid grid--2 mt-4">
                        @foreach ($products as $item)
                            <a href="{{ $item->url() }}" class="feature" style="padding: 18px; display: flex; gap: 14px; align-items: center">
                                <x-product-mark :product="$item" size="sm" />
                                <span><strong style="color: var(--heading); font-family: var(--font-display)">{{ $item->name }}</strong><br><small class="muted">{{ $item->category }}</small></span>
                            </a>
                        @endforeach
                    </div>
                </div>
                @include('partials.demo-form', ['products' => $products, 'selected' => $selected])
            </div>
        </div>
    </section>
@endsection
