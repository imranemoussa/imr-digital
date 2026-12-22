@extends('layouts.app')

@section('header', 'dark')

@section('content')
    <x-page-hero
        title="Ce que vos logiciels ne font pas encore, nous le construisons"
        lead="Un site, une application pour vos équipes terrain, une connexion au mobile money : la même équipe conçoit, développe et héberge."
        :crumbs="['Services' => null]"
    >
        <div class="actions mt-3">
            <a href="{{ route('contact') }}" class="btn btn--primary btn--lg">Parler de votre projet</a>
        </div>
    </x-page-hero>

    <section class="section">
        <div class="container">
            <ul class="index-list index-list--wide">
                @foreach ($services as $service)
                    <li>
                        <h2>{{ $service->title }}</h2>
                        <div>
                            <p>{{ $service->summary }}</p>
                            @if ($service->items)
                                <ul class="index-list__items">
                                    @foreach ($service->items as $item)<li>{{ $item['label'] ?? '' }}</li>@endforeach
                                </ul>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    <section class="section section--surface">
        <div class="container">
            <div class="section-head">
                <h2 class="h2">Toutes les deux semaines, vous voyez où en est le travail</h2>
            </div>
            <div class="steps">
                @foreach ([
                    ['title' => 'Le cadrage', 'text' => 'Qui fait quoi, ce qui bloque, ce que cela coûte : le besoin et le budget sont écrits.'],
                    ['title' => 'Les maquettes', 'text' => 'Vous validez les écrans avant la première ligne de code.'],
                    ['title' => 'Le développement', 'text' => 'Il avance par étapes de deux semaines, avec une démonstration à la fin.'],
                    ['title' => 'La mise en service', 'text' => 'Tests, déploiement et formation de vos équipes, puis maintenance.'],
                ] as $step)
                    <div class="step">
                        <h3>{{ $step['title'] }}</h3>
                        <p>{{ $step['text'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    @include('partials.flyers')

    <x-cta-band title="Décrivez votre projet, même en trois lignes" text="Vous recevez une première estimation sous 72 heures." />
@endsection
