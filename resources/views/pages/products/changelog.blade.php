@extends('layouts.app')

@section('header', 'dark')

@push('head')
@endpush

@section('content')
    <x-page-hero
        :eyebrow="$product->name"
        title="Nouveautés & historique des versions"
        :lead="'Toutes les évolutions de '.$product->name.' : nouvelles fonctionnalités, améliorations et correctifs.'"
        :crumbs="['Logiciels' => route('products.index'), $product->name => $product->url(), 'Nouveautés' => null]"
    />

    <section class="section">
        <div class="container container--narrow">
            @if ($releases->isEmpty())
                <p class="muted center">Aucune version publiée pour le moment.</p>
            @else
                <div class="timeline">
                    @foreach ($releases as $release)
                        <x-release-card :release="$release" />
                    @endforeach
                </div>
                {{ $releases->links() }}
            @endif
        </div>
    </section>

    <x-cta-band :product="$product" :title="'Envie de découvrir '.$product->name.' ?'" text="Demandez une démonstration personnalisée : un expert vous présente la dernière version appliquée à votre activité." />
@endsection
