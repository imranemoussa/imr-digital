@extends('layouts.app')

@section('header', 'dark')

@section('content')
    <x-page-hero
        title="De la boutique à l'usine, nous écrivons les logiciels du travail quotidien"
        lead="IMR Digital édite ses propres logiciels de gestion et construit des sites et des applications sur mesure."
        :crumbs="['À propos' => null]"
    />

    <section class="section">
        <div class="container">
            <div class="split">
                <div>
                    <p class="eyebrow">Notre histoire</p>
                    <h2 class="h2 mt-1">{{ setting('about_title', 'Du projet sur mesure à l\'édition de logiciels') }}</h2>
                    <div class="prose mt-2">
                        @foreach (preg_split('/\n\s*\n/', setting('about_text', "IMR Digital est une équipe de Niamey. Nous écrivons nos propres logiciels : GESKO pour les boutiques, Distri pour ceux qui produisent et distribuent, DocuCore pour les cabinets d'avocats et de notaires, Sahel Fuel pour les réseaux de stations-service, Rapido pour interroger ses chiffres en français.\n\nNous faisons aussi des sites web, des applications mobiles, des vidéos publicitaires et des affiches.")) as $paragraph)
                            <p>{{ $paragraph }}</p>
                        @endforeach
                    </div>
                </div>
                <div class="overview__card" style="text-align: center">
                    <x-logo layout="stacked" style="max-width: 280px; margin: 0 auto" />
                </div>
            </div>
        </div>
    </section>

    <section class="section section--surface">
        <div class="container index-split">
            <div class="index-split__head">
                <h2 class="h2">Ce que nous nous imposons</h2>
            </div>
            <ul class="index-list">
                @foreach ([
                    ['title' => 'Être utile', 'text' => 'Une fonction qui ne règle pas un vrai problème n\'a pas sa place dans le logiciel.'],
                    ['title' => 'Tenir tous les jours', 'text' => 'Une vente, un crédit ou un versement enregistré doit se retrouver.'],
                    ['title' => 'Rester joignables', 'text' => 'Nous connaissons nos clients, et ils savent qui appeler.'],
                    ['title' => 'Écouter le terrain', 'text' => 'Nos logiciels évoluent à partir de vos retours.'],
                ] as $value)
                    <li><h3>{{ $value['title'] }}</h3><p>{{ $value['text'] }}</p></li>
                @endforeach
            </ul>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="section-head">
                <h2 class="h2">Les logiciels que nous éditons</h2>
            </div>
            @include('partials.product-rows', ['items' => $products])
        </div>
    </section>

    <x-clients-marquee :clients="$clients" />

    <x-cta-band title="Dites-nous ce qui vous fait perdre du temps" text="Un stock faux, des crédits oubliés, des dossiers introuvables : nous vous dirons si l'un de nos logiciels suffit ou s'il faut construire." />
@endsection
