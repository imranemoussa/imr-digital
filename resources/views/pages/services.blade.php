@extends('layouts.app')

@section('header', 'dark')

@section('content')
    <x-page-hero
        eyebrow="Services"
        title="Votre partenaire digital, de l'idée à la production"
        lead="En plus de nos logiciels, notre équipe d'ingénieurs conçoit, développe et opère vos projets web et mobiles avec la même exigence de qualité."
        :crumbs="['Services' => null]"
    >
        <div class="actions mt-3">
            <a href="{{ route('contact') }}" class="btn btn--primary btn--lg">Parler de votre projet<x-glyph name="arrow-right" /></a>
        </div>
    </x-page-hero>

    <section class="section">
        <div class="container">
            <div class="grid grid--3">
                @foreach ($services as $service)
                    <article class="feature service-card reveal" data-delay="{{ $loop->index % 3 }}">
                        <h3>{{ $service->title }}</h3>
                        <p>{{ $service->summary }}</p>
                        @if ($service->items)
                            <ul>
                                @foreach ($service->items as $item)
                                    <li><x-glyph name="check" stroke="2.25" />{{ $item['label'] ?? '' }}</li>
                                @endforeach
                            </ul>
                        @endif
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section section--dark">
        <div class="container">
            <div class="split">
                <div>
                    <p class="eyebrow" style="color: var(--green-300)">Notre stack</p>
                    <h2 class="h2 mt-1">Des technologies éprouvées, maîtrisées de bout en bout</h2>
                    <p class="lead mt-1">Nous choisissons des technologies modernes, documentées et pérennes, pour des applications performantes et faciles à faire évoluer.</p>
                </div>
                <div class="audience-chips">
                    @foreach (['Laravel', 'PHP', 'Python', 'Django', 'Vue.js', 'React', 'Flutter', 'Kotlin', 'PostgreSQL', 'MySQL', 'Redis', 'Docker', 'Linux', 'API REST'] as $tech)
                        <span class="chip">{{ $tech }}</span>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="section-head section-head--center">
                <p class="eyebrow">Notre façon de travailler</p>
                <h2 class="h2">Un processus clair, des livraisons régulières</h2>
            </div>
            <div class="steps">
                @foreach ([
                    ['title' => 'Atelier de cadrage', 'text' => 'Objectifs, utilisateurs, périmètre : nous formalisons ensemble le besoin et le budget.'],
                    ['title' => 'Conception UX/UI', 'text' => 'Maquettes interactives validées avec vous avant la première ligne de code.'],
                    ['title' => 'Développement agile', 'text' => 'Sprints de deux semaines et démonstrations régulières de l\'avancement.'],
                    ['title' => 'Mise en production', 'text' => 'Tests, déploiement, formation et maintenance : nous restons à vos côtés.'],
                ] as $step)
                    <div class="step reveal" data-delay="{{ $loop->index }}">
                        <h3>{{ $step['title'] }}</h3>
                        <p>{{ $step['text'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <x-cta-band title="Un projet en tête ?" text="Parlez-nous de votre idée : nous revenons vers vous avec une première estimation sous 72 heures." />
@endsection
