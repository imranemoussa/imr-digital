{{--
    Hero de l'accueil : la page de crédits qu'on tient à la main, puis la même liste dans GESKO.
    Titre et sous-titre : Système › Paramètres du site › Accueil. Noms et montants : fictifs.
    Styles et animation : « Hero » dans home.css.
--}}
@props(['products'])
@php
    $title = setting('hero_title', 'On a remplacé le cahier. Pas vos habitudes.');
    $lastLine = setting('hero_highlight');
    $split = filled($lastLine) && str_contains($title, $lastLine);
    $gesko = $products->firstWhere('slug', 'gesko');
    $lines = [
        ['Hadiza', 'riz, 3 sacs', '45 000', false],
        ['Moussa', 'huile 5 L × 2', '13 000', true],
        ['Boubacar', 'lait en poudre', '22 500', false],
        ['Rakia', 'sucre', '8 000', false],
    ];
    $rows = [
        ['Hadiza Issa', 'depuis 12 jours', '45 000 F'],
        ['Moussa Garba', 'réglé le 20 décembre', null],
        ['Boubacar Ali', 'depuis 5 jours', '22 500 F'],
        ['Rakia Hamani', 'depuis 2 jours', '8 000 F'],
    ];
@endphp
<section class="hero-cahier">
    <div class="container hero-cahier__grid">
        <div>
            <h1 class="hero-cahier__title">
                @if ($split)
                    {{ typo(trim(\Illuminate\Support\Str::before($title, $lastLine))) }} <span>{{ typo($lastLine.\Illuminate\Support\Str::after($title, $lastLine)) }}</span>
                @else
                    {{ typo($title) }}
                @endif
            </h1>
            <p class="hero-cahier__lead">{{ typo(setting('hero_subtitle', 'Ventes, stock, crédits clients, versements : nos logiciels tiennent les comptes des boutiques, des usines et des distributeurs. Conçus à Niamey, en francs CFA.')) }}</p>
            <div class="hero-cahier__actions">
                <a href="{{ route('demo') }}" class="hero-cahier__btn">Demander une démo</a>
                <a href="#logiciels" class="hero-cahier__link">Voir les logiciels</a>
            </div>
        </div>

        <div class="cahier" role="img" aria-label="Une page de cahier où sont notés les crédits des clients, et la même liste tenue dans GESKO.">
            <div class="cahier__page" aria-hidden="true">
                <p class="cahier__head">Crédits, décembre</p>
                @foreach ($lines as $i => [$name, $what, $amount, $paid])
                    <p @class(['cahier__line', 'cahier__line--paid' => $paid]) style="--i: {{ $i }}"><span><b>{{ $name }}</b> {{ $what }}</span><span>{{ $amount }}</span></p>
                @endforeach
            </div>
            <div class="cahier__app" aria-hidden="true">
                <p class="cahier__bar">@if ($gesko)<x-product-mark :product="$gesko" size="sm" />@endif Crédits clients</p>
                <ul class="cahier__rows">
                    @foreach ($rows as $i => [$name, $since, $amount])
                        <li style="--i: {{ $i }}"><strong>{{ $name }}</strong><small>{{ $since }}</small>@if ($amount)<span class="amount">{{ typo($amount) }}</span>@else<span class="amount is-paid">Réglé</span>@endif</li>
                    @endforeach
                </ul>
                <p class="cahier__foot"><span>À recouvrer</span><span>{{ typo('75 500 F') }}</span></p>
            </div>
        </div>
    </div>
</section>
