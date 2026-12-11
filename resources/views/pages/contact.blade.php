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
                        <div><strong>Téléphone</strong><a href="{{ phone_href(company('phone')) }}">{{ company('phone') }}</a></div>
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
                    @if (session('status') === 'contact-sent')
                        <div class="alert alert--success" role="status">
                            <x-glyph name="check-circle" />
                            <div><strong>Message envoyé, merci !</strong>Nous revenons vers vous très rapidement.</div>
                        </div>
                    @endif
                    @if ($errors->any())
                        <div class="alert alert--error" role="alert">
                            <x-glyph name="alert-circle" />
                            <div><strong>Le formulaire contient des erreurs.</strong>Merci de vérifier les champs signalés.</div>
                        </div>
                    @endif
                    <form method="POST" action="{{ route('contact.store') }}" data-submit-once novalidate>
                        @csrf
                        <div class="form-grid">
                            <x-form.field name="full_name" label="Nom complet" required autocomplete="name" />
                            <x-form.field name="email" label="E-mail" type="email" required autocomplete="email" />
                            <x-form.field name="phone" label="Téléphone" type="tel" autocomplete="tel" />
                            <x-form.field name="company" label="Entreprise" autocomplete="organization" />
                            <x-form.field name="subject" label="Objet" required full />
                            <x-form.field name="message" label="Message" type="textarea" required full />
                            <div class="is-full">
                                <label class="consent">
                                    <input type="checkbox" name="consent" value="1" @checked(old('consent')) required>
                                    <span>J'accepte que mes données soient utilisées pour traiter ma demande. <a href="{{ route('privacy') }}">Politique de confidentialité</a></span>
                                </label>
                                @error('consent')<p class="field__error">{{ $message }}</p>@enderror
                            </div>
                            <div class="hp" aria-hidden="true"><label>Site web<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
                            <div class="is-full"><button type="submit" class="btn btn--primary btn--lg btn--block">Envoyer le message<x-glyph name="send" /></button></div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
