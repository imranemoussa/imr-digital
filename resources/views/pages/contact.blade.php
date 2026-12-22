@extends('layouts.app')

@section('header', 'dark')

@section('content')
    <x-page-hero
        eyebrow="Contact"
        title="Parlons de votre projet"
        lead="Une question sur nos logiciels, un projet web ou mobile, une demande de partenariat ? Notre équipe vous répond sous 24 heures ouvrées."
        :crumbs="['Contact' => null]"
    />

    <section class="section">
        <div class="container">
            <div class="split split--top">
                <div class="contact-cards">
                    <div class="contact-card">
                        <span class="contact-card__icon"><x-glyph name="mail" /></span>
                        <div><strong>E-mail</strong><a href="mailto:{{ company('email') }}">{{ company('email') }}</a></div>
                    </div>
                    <div class="contact-card">
                        <span class="contact-card__icon"><x-glyph name="phone" /></span>
                        <div><strong>Téléphone</strong>@foreach (array_filter([company('phone'), company('phone2')]) as $phone)<a href="{{ phone_href($phone) }}">{{ $phone }}</a>@if (! $loop->last)<br>@endif @endforeach</div>
                    </div>
                    <div class="contact-card">
                        <span class="contact-card__icon"><x-glyph name="map-pin" /></span>
                        <div><strong>Adresse</strong><p>{{ company('address') }}</p></div>
                    </div>
                    <div class="contact-card">
                        <span class="contact-card__icon"><x-glyph name="clock" /></span>
                        <div><strong>Horaires</strong><p>{{ setting('opening_hours', 'Du lundi au vendredi, de 8 h à 18 h') }}</p></div>
                    </div>
                    <div class="contact-card">
                        <span class="contact-card__icon"><x-glyph name="headset" /></span>
                        <div><strong>Support client</strong><p>Déjà client ? Contactez directement le support depuis votre logiciel ou à <a href="mailto:{{ setting('support_email', 'support@imr-digital.com') }}">{{ setting('support_email', 'support@imr-digital.com') }}</a>.</p></div>
                    </div>
                </div>

                <div class="form-card">
                    @include('partials.contact-form')
                </div>
            </div>
        </div>
    </section>
@endsection
