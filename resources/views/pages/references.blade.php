@extends('layouts.app')

@section('header', 'dark')

@section('content')
    <x-page-hero
        eyebrow="Références"
        title="Ils nous font confiance"
        lead="Entreprises, institutions, écoles, distributeurs : découvrez les organisations qui s'appuient au quotidien sur IMR Digital."
        :crumbs="['Références' => null]"
    />

    <x-clients-marquee :clients="$clients" title="Plus de {{ max($clients->count(), 1) }} organisations accompagnées" />

    <section class="section">
        <div class="container">
            <div class="clients-wall">
                @foreach ($clients as $client)
                    <div class="clients-wall__item reveal" data-delay="{{ $loop->index % 4 }}">
                        <x-client-logo :client="$client" />
                        @if ($client->sector)<span class="clients-wall__meta">{{ $client->sector }}</span>@endif
                        @if ($client->products->isNotEmpty())
                            <span class="clients-wall__dots" title="{{ $client->products->pluck('name')->implode(', ') }}">
                                {{ $client->products->pluck('name')->implode(' · ') }}
                            </span>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    @if ($testimonials->isNotEmpty())
        <section class="section section--surface">
            <div class="container">
                <div class="section-head section-head--center">
                    <p class="eyebrow">Témoignages</p>
                    <h2 class="h2">La parole à nos clients</h2>
                </div>
                <div class="grid grid--3">
                    @foreach ($testimonials as $testimonial)
                        <x-testimonial-card :testimonial="$testimonial" class="reveal" data-delay="{{ $loop->index % 3 }}" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <x-cta-band title="Rejoignez nos clients" />
@endsection
