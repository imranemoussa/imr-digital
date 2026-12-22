@extends('layouts.app')

@section('header', 'dark')

@section('content')
    <x-page-hero
        title="Boutique, usine, dossiers : à chaque métier son logiciel"
        lead="GESKO tient la caisse et le stock. Distri suit la marchandise jusqu'à l'encaissement. DocuCore tient les dossiers des cabinets d'avocats, de notaires et d'huissiers. Sahel Fuel recoupe les pompes, les cuves et la caisse des stations-service. Rapido répond à vos questions sur les chiffres."
        :crumbs="['Logiciels' => null]"
    />

    <section class="section">
        <div class="container">
            <div class="products-grid">
                @foreach ($products as $product)
                    @include('partials.product-card', ['product' => $product])
                @endforeach
            </div>
        </div>
    </section>

    <section class="section section--surface">
        <div class="container">
            <h2 class="h2"><mark class="surligne" data-surligne>Ce qui ne change pas d'un logiciel à l'autre</mark></h2>
            <dl class="facts">
                <div><dt>Où il tourne</dt><dd>Chez nous dans le cloud, ou sur vos serveurs</dd></div>
                <div><dt>Avec quoi</dt><dd>Un navigateur, une tablette ou un téléphone</dd></div>
                <div><dt>Qui voit quoi</dt><dd>Des droits par rôle et un journal des actions</dd></div>
                <div><dt>Les mises à jour</dt><dd>Comprises, corrections et nouveautés</dd></div>
            </dl>
        </div>
    </section>

    <x-clients-marquee :clients="$clients" />

    <x-cta-band title="Vous ne savez pas lequel choisir ?" text="Dites-nous ce que vous vendez, stockez ou classez : nous vous dirons lequel prendre." />
@endsection
