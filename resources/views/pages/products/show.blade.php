@extends('layouts.app')

@section('header', 'dark')
@section('body_class', 'product-page')

@php
    $sections = array_filter([
        'apercu' => 'Aperçu',
        'fonctionnalites' => $product->features ? 'Fonctionnalités' : null,
        'modules' => $product->modules ? 'Modules' : null,
        'tarifs' => $product->plans ? 'Tarifs' : null,
        'nouveautes' => $releases->isNotEmpty() ? 'Nouveautés' : null,
        'faq' => $product->faqs ? 'FAQ' : null,
        'demo' => 'Démo',
    ]);
@endphp

@push('head')
    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'SoftwareApplication',
            'name' => $product->name,
            'applicationCategory' => 'BusinessApplication',
            'operatingSystem' => 'Web, Android, iOS',
            'description' => $product->summary,
            'softwareVersion' => $product->currentVersion(),
            'url' => $product->url(),
            'publisher' => ['@type' => 'Organization', 'name' => config('company.name')],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}
    </script>
@endpush

@section('content')
    {{-- Hero --}}
    <section class="hero product-hero">
        <div class="container">
            <nav class="breadcrumb" aria-label="Fil d'Ariane">
                <a href="{{ route('home') }}">Accueil</a><x-glyph name="chevron-right" />
                <a href="{{ route('products.index') }}">Logiciels</a><x-glyph name="chevron-right" />
                <span aria-current="page">{{ $product->name }}</span>
            </nav>
            <div class="hero__grid">
                <div>
                    <div class="product-hero__brand reveal">
                        <x-product-mark :product="$product" size="lg" />
                        <div><strong>{{ $product->name }}</strong><span>{{ $product->category }}</span></div>
                    </div>
                    <h1 class="display reveal" data-delay="1" style="font-size: clamp(2.2rem, 4.6vw, 3.6rem)">{{ $product->hero_title }}</h1>
                    @if ($product->hero_subtitle)<p class="lead reveal" data-delay="2">{{ $product->hero_subtitle }}</p>@endif
                    <div class="actions reveal" data-delay="3">
                        <a href="#demo" class="btn btn--accent btn--lg">Demander une démo<x-glyph name="arrow-right" /></a>
                        @if ($product->plans)
                            <a href="#tarifs" class="btn btn--ghost-light btn--lg">Voir les tarifs</a>
                        @elseif ($product->app_url)
                            <a href="{{ $product->app_url }}" class="btn btn--ghost-light btn--lg" target="_blank" rel="noopener">Accéder à l'application</a>
                        @endif
                    </div>
                    <div class="product-hero__meta reveal" data-delay="3">
                        @if ($product->latestRelease)
                            <a href="{{ route('products.changelog', $product->slug) }}"><span class="version-pill">v{{ $product->latestRelease->version }}</span>Mis à jour le {{ $product->latestRelease->released_at->translatedFormat('d F Y') }}</a>
                        @endif
                        @if ($product->docs_url)
                            <a href="{{ $product->docs_url }}" target="_blank" rel="noopener"><x-glyph name="book" />Documentation</a>
                        @endif
                        @if ($product->brochure)
                            <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($product->brochure) }}" target="_blank" rel="noopener"><x-glyph name="download" />Brochure PDF</a>
                        @endif
                    </div>
                </div>
                <div class="hero-visual reveal" data-delay="2">
                    @if ($product->hero_image)
                        <img src="{{ $product->heroImageUrl() }}" alt="Capture d'écran de {{ $product->name }}" class="mockup" style="width: 100%">
                    @else
                        <x-mockup :product="$product" />
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- Sous-navigation --}}
    <nav class="subnav" data-subnav aria-label="Sections de la page {{ $product->name }}">
        <div class="container subnav__inner">
            <span class="subnav__brand"><x-product-mark :product="$product" size="sm" style="--size: 28px" />{{ $product->name }}</span>
            <div class="subnav__links">
                @foreach ($sections as $id => $label)
                    <a href="#{{ $id }}">{{ $label }}</a>
                @endforeach
            </div>
            <a href="#demo" class="btn btn--accent btn--sm">Essayer {{ $product->name }}</a>
        </div>
    </nav>

    {{-- Aperçu --}}
    <section class="section" id="apercu">
        <div class="container">
            @if ($product->stats)
                <div class="stats-band reveal" style="margin-bottom: clamp(56px, 7vw, 96px)">
                    @foreach (collect($product->stats)->take(4) as $stat)
                        <div class="stats-band__item">
                            <span class="stats-band__value">{{ $stat['value'] ?? '' }}</span>
                            <span class="stats-band__label">{{ $stat['label'] ?? '' }}</span>
                        </div>
                    @endforeach
                </div>
            @endif
            <div class="split split--top">
                <div>
                    <p class="eyebrow">Pourquoi {{ $product->name }}</p>
                    <h2 class="h2 mt-1">{{ $product->tagline }}</h2>
                    <div class="prose mt-2">{!! $product->description ? str($product->description)->sanitizeHtml() : '<p>'.e($product->summary).'</p>' !!}</div>
                    @if ($product->audiences)
                        <p class="eyebrow eyebrow--plain mt-3" style="color: var(--muted)">Conçu pour</p>
                        <div class="audience-chips mt-1">
                            @foreach ($product->audiences as $audience)
                                <span class="chip">{{ $audience['label'] ?? '' }}</span>
                            @endforeach
                        </div>
                    @endif
                </div>
                @if ($product->benefits)
                    <div class="overview__card reveal">
                        <ul class="checklist">
                            @foreach ($product->benefits as $benefit)
                                <li>
                                    <span class="checklist__icon"><x-glyph name="check" stroke="2.5" /></span>
                                    <div><strong>{{ $benefit['title'] ?? '' }}</strong>@if (! empty($benefit['description']))<p>{{ $benefit['description'] }}</p>@endif</div>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- Fonctionnalités --}}
    @if ($product->features)
        <section class="section section--surface" id="fonctionnalites">
            <div class="container">
                <div class="section-head section-head--center">
                    <p class="eyebrow">Fonctionnalités</p>
                    <h2 class="h2">Tout ce qu'il faut, rien de superflu</h2>
                    <p class="lead">{{ $product->name }} réunit les outils essentiels de votre métier dans une interface claire, pensée pour un usage quotidien.</p>
                </div>
                <div class="grid grid--3">
                    @foreach ($product->features as $feature)
                        <div class="feature reveal" data-delay="{{ $loop->index % 3 }}">
                            <h3>{{ $feature['title'] ?? '' }}</h3>
                            <p>{{ $feature['description'] ?? '' }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Comment ça marche --}}
    @if ($product->steps)
        <section class="section">
            <div class="container">
                <div class="section-head">
                    <p class="eyebrow">Comment ça marche</p>
                    <h2 class="h2">Opérationnel en quelques étapes</h2>
                </div>
                <div class="steps">
                    @foreach ($product->steps as $step)
                        <div class="step reveal" data-delay="{{ $loop->index % 4 }}">
                            <h3>{{ $step['title'] ?? '' }}</h3>
                            <p>{{ $step['description'] ?? '' }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Modules --}}
    @if ($product->modules)
        <section class="section section--surface" id="modules">
            <div class="container">
                <div class="section-head">
                    <p class="eyebrow">Modules</p>
                    <h2 class="h2">Une solution modulaire, à votre mesure</h2>
                    <p class="lead">Activez les modules dont vous avez besoin aujourd'hui, ajoutez les autres quand votre organisation évolue.</p>
                </div>
                <div class="modules" data-tabs>
                    <div class="modules__tabs" role="tablist" aria-label="Modules de {{ $product->name }}">
                        @foreach ($product->modules as $module)
                            <button type="button" class="modules__tab" role="tab" id="tab-{{ $loop->index }}" aria-controls="panel-{{ $loop->index }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}" @unless ($loop->first) tabindex="-1" @endunless>
                                {{ $module['title'] ?? '' }}
                            </button>
                        @endforeach
                    </div>
                    @foreach ($product->modules as $module)
                        <div class="modules__panel" role="tabpanel" id="panel-{{ $loop->index }}" aria-labelledby="tab-{{ $loop->index }}" @unless ($loop->first) hidden @endunless>
                            <h3>{{ $module['title'] ?? '' }}</h3>
                            <p>{{ $module['description'] ?? '' }}</p>
                            @if (! empty($module['items']))
                                <ul>
                                    @foreach (preg_split('/\r?\n/', trim($module['items'])) as $line)
                                        @if (trim($line) !== '')<li><x-glyph name="check" stroke="2.25" />{{ trim($line) }}</li>@endif
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Captures d'écran --}}
    @if ($product->screenshots)
        <section class="section">
            <div class="container">
                <div class="section-head section-head--center">
                    <p class="eyebrow">En images</p>
                    <h2 class="h2">Découvrez l'interface de {{ $product->name }}</h2>
                </div>
                <div class="gallery">
                    @foreach ($product->screenshots as $shot)
                        <figure class="reveal" data-delay="{{ $loop->index % 3 }}"><img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($shot) }}" alt="Capture d'écran de {{ $product->name }}" loading="lazy"></figure>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Intégrations --}}
    @if ($product->integrations)
        <section class="section section--tight section--dark">
            <div class="container">
                <div class="split">
                    <div>
                        <p class="eyebrow" style="color: var(--green-300)">Intégrations</p>
                        <h2 class="h2 mt-1">Connecté à votre écosystème</h2>
                        <p class="lead mt-1">{{ $product->name }} échange avec les outils que vous utilisez déjà, et dispose d'une API pour aller plus loin.</p>
                    </div>
                    <div class="audience-chips">
                        @foreach ($product->integrations as $integration)
                            <span class="chip">{{ $integration['label'] ?? '' }}</span>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endif

    <x-clients-marquee :clients="$clients" :title="'Ils utilisent '.$product->name" />

    {{-- Témoignages --}}
    @if ($product->testimonials->isNotEmpty())
        <section class="section">
            <div class="container">
                <div class="section-head section-head--center">
                    <p class="eyebrow">Témoignages</p>
                    <h2 class="h2">Ce que disent nos utilisateurs</h2>
                </div>
                <div class="grid grid--3">
                    @foreach ($product->testimonials->take(3) as $testimonial)
                        <x-testimonial-card :testimonial="$testimonial" :show-product="false" class="reveal" data-delay="{{ $loop->index }}" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Tarifs --}}
    @if ($product->plans)
        <section class="section section--surface" id="tarifs">
            <div class="container">
                <div class="section-head section-head--center">
                    <p class="eyebrow">Tarifs</p>
                    <h2 class="h2">Une offre adaptée à chaque organisation</h2>
                    <p class="lead">Installation, formation et support inclus. Sans engagement caché.</p>
                </div>
                <div class="pricing">
                    @foreach ($product->plans as $plan)
                        <div @class(['plan', 'reveal', 'plan--featured' => ! empty($plan['highlighted'])]) data-delay="{{ $loop->index }}">
                            @if (! empty($plan['highlighted']))<span class="plan__badge">Le plus choisi</span>@endif
                            <h3>{{ $plan['name'] ?? '' }}</h3>
                            <p class="plan__desc">{{ $plan['description'] ?? '' }}</p>
                            <div class="plan__price">{{ $plan['price'] ?? 'Sur devis' }}</div>
                            <div class="plan__period">{{ $plan['period'] ?? '' }}</div>
                            <ul>
                                @foreach (preg_split('/\r?\n/', trim($plan['features'] ?? '')) as $line)
                                    @if (trim($line) !== '')<li><x-glyph name="check" stroke="2.25" />{{ trim($line) }}</li>@endif
                                @endforeach
                            </ul>
                            <a href="#demo" @class(['btn', 'btn--block', 'btn--accent' => ! empty($plan['highlighted']), 'btn--outline' => empty($plan['highlighted'])])>{{ $plan['cta'] ?? 'Demander un devis' }}</a>
                        </div>
                    @endforeach
                </div>
                <p class="pricing-note">Tarifs indicatifs hors taxes. Une offre personnalisée vous est remise après étude de vos besoins.</p>
            </div>
        </section>
    @endif

    {{-- Nouveautés --}}
    @if ($releases->isNotEmpty())
        <section class="section" id="nouveautes">
            <div class="container">
                <div class="section-head section-head--split">
                    <div>
                        <p class="eyebrow">Nouveautés</p>
                        <h2 class="h2">{{ $product->name }} évolue en permanence</h2>
                        <p class="lead">Les mises à jour sont incluses dans votre abonnement et déployées sans interruption de service.</p>
                    </div>
                    <a href="{{ route('products.changelog', $product->slug) }}" class="btn btn--outline">Historique complet<x-glyph name="arrow-right" /></a>
                </div>
                <div class="grid grid--3">
                    @foreach ($releases as $release)
                        <x-release-card :release="$release" class="reveal" data-delay="{{ $loop->index }}" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- FAQ --}}
    @if ($product->faqs)
        <section class="section section--surface" id="faq">
            <div class="container container--narrow">
                <div class="section-head section-head--center">
                    <p class="eyebrow">FAQ</p>
                    <h2 class="h2">Questions fréquentes</h2>
                </div>
                <div class="faq">
                    @foreach ($product->faqs as $faq)
                        <details @if ($loop->first) open @endif>
                            <summary>{{ $faq['question'] ?? '' }}<x-glyph name="plus" /></summary>
                            <div>{{ $faq['answer'] ?? '' }}</div>
                        </details>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Démo --}}
    <section class="section" id="demo">
        <div class="container">
            <div class="split split--top">
                <div>
                    <p class="eyebrow">Démonstration</p>
                    <h2 class="h2 mt-1">Voyez {{ $product->name }} en action</h2>
                    <p class="lead mt-1">En 30 minutes, un expert vous présente {{ $product->name }} appliqué à votre activité et répond à toutes vos questions.</p>
                    <ul class="checklist mt-3">
                        @foreach (['Démonstration personnalisée, en ligne ou dans vos locaux', 'Étude de vos besoins et recommandations', 'Proposition tarifaire claire et sans engagement'] as $point)
                            <li><span class="checklist__icon"><x-glyph name="check" stroke="2.5" /></span><div><strong>{{ $point }}</strong></div></li>
                        @endforeach
                    </ul>
                </div>
                @include('partials.demo-form', ['product' => $product])
            </div>
        </div>
    </section>

    {{-- Autres logiciels --}}
    @if ($others->isNotEmpty())
        <section class="section section--surface">
            <div class="container">
                <div class="section-head">
                    <p class="eyebrow" style="color: var(--green-500)">La suite IMR Digital</p>
                    <h2 class="h2">Complétez avec nos autres logiciels</h2>
                </div>
                <div class="grid grid--3">
                    @foreach ($others as $other)
                        <a href="{{ $other->url() }}" class="feature reveal" data-delay="{{ $loop->index }}">
                            <x-product-mark :product="$other" style="margin-bottom: 18px" />
                            <h3>{{ $other->name }}</h3>
                            <p>{{ $other->tagline }}</p>
                            <span class="link-arrow mt-1">Découvrir<x-glyph name="arrow-right" /></span>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
