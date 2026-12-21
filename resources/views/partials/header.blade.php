@php
    $current = request()->route()?->getName() ?? '';
    $is = fn (string ...$names) => collect($names)->contains(fn ($name) => \Illuminate\Support\Str::is($name, $current));
    $links = [
        ['route' => 'services', 'label' => 'Services', 'active' => $is('services')],
        ['route' => 'references', 'label' => 'Références', 'active' => $is('references')],
        ['route' => 'about', 'label' => 'À propos', 'active' => $is('about')],
        ['route' => 'blog.index', 'label' => 'Blog', 'active' => $is('blog.*')],
    ];
    $announcement = setting('announcement_enabled') ? setting('announcement_text') : null;
@endphp

@if ($announcement)
    <div class="announcement">
        <a href="{{ setting('announcement_url') ?: '#' }}">
            <x-glyph name="sparkles" /><span>{!! nl2br(e($announcement)) !!}</span>
            @if (setting('announcement_url'))<x-glyph name="arrow-right" />@endif
        </a>
    </div>
@endif

<div class="topbar">
    <div class="container topbar__inner">
        @foreach (array_filter([company('phone'), company('phone2')]) as $phone)
            <a href="{{ phone_href($phone) }}"><x-glyph name="phone" />{{ $phone }}</a>
        @endforeach
        <a href="mailto:{{ company('email') }}" class="topbar__mail"><x-glyph name="mail" />{{ company('email') }}</a>
    </div>
</div>

<header @class(['site-header', 'site-header--dark' => $dark]) data-header>
    <div class="container navbar">
        <a href="{{ route('home') }}" class="brand" aria-label="IMR Digital — Accueil">
            <x-logo :variant="$dark ? 'light' : 'dark'" />
        </a>

        <nav class="main-nav" aria-label="Navigation principale">
            <ul class="main-nav__list">
                <li class="main-nav__item has-mega">
                    <a href="{{ route('products.index') }}" @class(['main-nav__link', 'is-active' => $is('products.*')])>
                        Logiciels<x-glyph name="chevron-down" class="main-nav__caret" />
                    </a>
                    <div class="mega">
                        <div class="mega__grid">
                            @foreach ($navProducts as $item)
                                <a href="{{ $item->url() }}" class="mega__item">
                                    <x-product-mark :product="$item" size="sm" />
                                    <span><strong>{{ $item->name }}</strong><span>{{ $item->category }} — {{ \Illuminate\Support\Str::limit($item->tagline, 60) }}</span></span>
                                </a>
                            @endforeach
                        </div>
                        <div class="mega__foot">
                            <span>Une suite intégrée, en cloud ou sur vos serveurs.</span>
                            <a href="{{ route('products.index') }}" class="link-arrow">Tous nos logiciels<x-glyph name="arrow-right" /></a>
                        </div>
                    </div>
                </li>
                @foreach ($links as $link)
                    <li class="main-nav__item">
                        <a href="{{ route($link['route']) }}" @class(['main-nav__link', 'is-active' => $link['active']]) @if ($link['active']) aria-current="page" @endif>{{ $link['label'] }}</a>
                    </li>
                @endforeach
            </ul>
        </nav>

        <div class="navbar__actions">
            <a href="{{ route('contact') }}" class="navbar__link">Contact</a>
            <a href="{{ route('demo') }}" class="btn btn--primary btn--sm navbar__cta">Demander une démo</a>
            <button type="button" class="burger" data-menu-toggle aria-expanded="false" aria-controls="mobile-menu" aria-label="Ouvrir le menu">
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>
</header>

<div class="mobile-menu" id="mobile-menu" data-mobile-menu hidden>
    <div class="mobile-menu__panel" role="dialog" aria-modal="true" aria-label="Menu">
        <div class="mobile-menu__head">
            <x-logo variant="light" />
            <button type="button" class="mobile-menu__close" data-menu-close aria-label="Fermer le menu"><x-glyph name="x" /></button>
        </div>
        <div>
            <p class="mobile-menu__group">Logiciels</p>
            <ul class="mobile-menu__list">
                @foreach ($navProducts as $item)
                    <li><a href="{{ $item->url() }}"><x-product-mark :product="$item" size="sm" />{{ $item->name }}</a></li>
                @endforeach
            </ul>
        </div>
        <div>
            <p class="mobile-menu__group">Entreprise</p>
            <ul class="mobile-menu__list">
                <li><a href="{{ route('home') }}" @class(['is-active' => $is('home')])>Accueil</a></li>
                @foreach ($links as $link)
                    <li><a href="{{ route($link['route']) }}" @class(['is-active' => $link['active']])>{{ $link['label'] }}</a></li>
                @endforeach
                <li><a href="{{ route('contact') }}" @class(['is-active' => $is('contact')])>Contact</a></li>
            </ul>
        </div>
        <div class="mobile-menu__foot">
            <a href="{{ route('demo') }}" class="btn btn--primary btn--block">Demander une démo</a>
        </div>
    </div>
</div>
