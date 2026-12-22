@props(['product'])
{{--
    Visuel d'un logiciel : sa capture d'écran si elle existe, sinon un dessin au trait de son métier,
    sinon son aperçu reconstruit en code (components/previews). Tous disparaissent dès qu'une capture
    est ajoutée dans l'administration.
--}}
@php
    $figures = [
        'distri' => ['slow', 'Dessin : des caisses avancent sur un convoyeur et passent un contrôle.'],
        'docucore' => ['drawer', "Dessin : un meuble de classement dont un tiroir s'ouvre."],
        'gesko' => ['basket', 'Dessin : un panier de courses qui penche vers le pointeur.'],
        'rapido' => ['query', "Dessin : un point d'interrogation dont la boule roule."],
    ];
    [$figure, $label] = $figures[$product->slug] ?? [null, null];
    $preview = 'components.previews.'.$product->slug;
@endphp
@if ($product->hero_image)
    <img {{ $attributes->class('product-visual product-visual--screen') }} src="{{ $product->heroImageUrl() }}" alt="Écran de {{ $product->name }}" width="1400" height="788" loading="lazy">
@elseif ($figure)
    <div {{ $attributes->class('product-visual product-visual--figure') }} data-figure="{{ $figure }}" data-figure-src="{{ asset_versioned('assets/js/figures.js') }}" data-figure-label="{{ $label }}"></div>
@elseif (view()->exists($preview))
    <div {{ $attributes->class('product-visual product-visual--preview') }}><x-dynamic-component :component="'previews.'.$product->slug" :product="$product" /></div>
@endif
