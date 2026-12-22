@props(['product'])
{{--
    Visuel d'un logiciel : sa capture d'écran si elle existe, sinon un dessin au trait de son métier.
    Le dessin disparaît tout seul dès qu'une capture est ajoutée dans l'administration.
--}}
@php
    $figures = [
        'distri' => ['slow', 'Dessin : des caisses avancent sur un convoyeur et passent un contrôle.'],
        'docucore' => ['drawer', "Dessin : un meuble de classement dont un tiroir s'ouvre."],
    ];
    [$figure, $label] = $figures[$product->slug] ?? [null, null];
@endphp
@if ($product->hero_image)
    <img {{ $attributes->class('product-visual product-visual--screen') }} src="{{ $product->heroImageUrl() }}" alt="Écran de {{ $product->name }}" width="1400" height="788" loading="lazy">
@elseif ($figure)
    <div {{ $attributes->class('product-visual product-visual--figure') }} data-figure="{{ $figure }}" data-figure-src="{{ asset_versioned('assets/js/figures.js') }}" data-figure-label="{{ $label }}"></div>
@endif
