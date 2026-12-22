{{--
    Hero de l'accueil : un mur courbe fait des vrais écrans des logiciels.
    Au défilement, la vue avance jusqu'à l'écran central (voir « Hero : le mur » dans app.js et home.css).
    Sans JavaScript ou avec « réduire les animations », le mur reste fixe et la légende suit en dessous.
--}}
@props(['products'])
@php
    $title = setting('hero_title', 'Les logiciels qui font tourner votre entreprise');
    $lastLine = setting('hero_highlight');
    $split = filled($lastLine) && str_contains($title, $lastLine);
    $focus = $products->firstWhere('slug', 'gesko') ?? $products->first(fn ($product) => filled($product->hero_image));
    $panel = fn (string $file) => asset_versioned('assets/images/'.$file);
@endphp
<section class="wall" data-wall>
    <div class="wall__stage">
        <div class="wall__copy container" data-wall-copy>
            <h1 class="wall__title">
                @if ($split)
                    {{ trim(\Illuminate\Support\Str::before($title, $lastLine)) }} <span>{{ $lastLine }}{{ \Illuminate\Support\Str::after($title, $lastLine) }}</span>
                @else
                    {{ $title }}
                @endif
            </h1>
            <p class="wall__lead">{{ setting('hero_subtitle', 'Caisse, stock, distribution, documents et assistant IA, conçus à Niamey.') }}</p>
            <div class="wall__actions">
                <a href="{{ route('demo') }}" class="wall__btn">Demander une démo</a>
                <a href="#logiciels" class="wall__link">Voir les logiciels</a>
            </div>
        </div>

        <div class="wall__scene" data-wall-scene>
            <div class="wall__arc" data-wall-arc>
                <img class="wall__panel" style="--at: var(--a2); --side: -1" src="{{ $panel('products/rapido-rapport.jpg') }}" alt="" width="1400" height="788">
                <img class="wall__panel" style="--at: var(--a1); --side: -1" src="{{ $panel('products/gesko-caisse.jpg') }}" alt="" width="1400" height="788">
                <img class="wall__panel wall__panel--focus" style="--at: 0; --side: 1" src="{{ $focus?->hero_image ? $focus->heroImageUrl() : $panel('products/gesko-tableau.jpg') }}" alt="Tableau de bord de {{ $focus?->name ?? 'GESKO' }}" width="1400" height="788" fetchpriority="high">
                <img class="wall__panel" style="--at: var(--a1); --side: 1" src="{{ $panel('products/rapido-graphique.jpg') }}" alt="" width="1400" height="788">
                <img class="wall__panel" style="--at: var(--a2); --side: 1" src="{{ $panel('products/gesko-stock.jpg') }}" alt="" width="1400" height="788">
            </div>
        </div>

        @if ($focus)
            <div class="wall__focus container" data-wall-focus>
                <p class="wall__focus-title">{{ typo($focus->hero_title) }}</p>
                <a href="{{ $focus->url() }}" class="wall__link">Découvrir {{ $focus->name }}</a>
            </div>
        @endif
    </div>
</section>
