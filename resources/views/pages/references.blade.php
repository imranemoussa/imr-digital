@extends('layouts.app')

@section('header', 'dark')

@section('content')
    <x-page-hero
        eyebrow="Références"
        title="Ils nous font confiance"
        lead="Les organisations qui travaillent avec IMR Digital."
        :crumbs="['Références' => null]"
    />

    <section class="section">
        <div class="container">
            <div class="clients-wall">
                @foreach ($clients as $client)
                    <div class="clients-wall__item">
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
                        <x-testimonial-card :testimonial="$testimonial" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <x-cta-band title="Montrez-nous comment vous travaillez" />
@endsection
