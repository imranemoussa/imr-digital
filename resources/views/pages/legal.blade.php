@extends('layouts.app')

@section('header', 'dark')

@section('content')
    @if ($page === 'legal')
        <x-page-hero title="Mentions légales" :crumbs="['Mentions légales' => null]" />
        <section class="section">
            <div class="container legal">
                <h2>Éditeur du site</h2>
                <p>{{ config('company.legal_name') }} — {{ company('address') }}<br>E-mail : {{ company('email') }} — Téléphone : {{ company('phone') }}</p>
                <p>{{ setting('legal_registration', 'RCCM et NIF : à compléter.') }}</p>
                <h2>Directeur de la publication</h2>
                <p>{{ setting('legal_director', 'À compléter.') }}</p>
                <h2>Hébergement</h2>
                <p>{{ setting('legal_host', 'À compléter (nom, adresse et téléphone de l\'hébergeur).') }}</p>
                <h2>Propriété intellectuelle</h2>
                <p>L'ensemble des contenus de ce site (textes, logos, marques GESKO, Distri, Rapido, DocuCore, Sahel Fuel, visuels) est la propriété exclusive d'{{ config('company.legal_name') }}. Toute reproduction sans autorisation préalable est interdite.</p>
            </div>
        </section>
    @else
        <x-page-hero title="Politique de confidentialité" :crumbs="['Confidentialité' => null]" />
        <section class="section">
            <div class="container legal">
                <h2>Données collectées</h2>
                <p>Lorsque vous utilisez nos formulaires (contact, demande de démonstration), nous collectons les informations que vous saisissez : nom, e-mail, téléphone, entreprise, fonction et message, ainsi que votre adresse IP à des fins de sécurité.</p>
                <h2>Finalités</h2>
                <ul>
                    <li>Répondre à vos demandes et organiser les démonstrations ;</li>
                    <li>Assurer le suivi commercial de votre projet ;</li>
                    <li>Protéger le site contre les abus (limitation des envois, anti-spam).</li>
                </ul>
                <h2>Durée de conservation</h2>
                <p>Les demandes sont conservées 3 ans à compter du dernier contact, puis supprimées.</p>
                <h2>Vos droits</h2>
                <p>Vous pouvez demander l'accès, la rectification ou la suppression de vos données en écrivant à {{ company('email') }}.</p>
                <h2>Cookies</h2>
                <p>Ce site n'utilise que des cookies techniques nécessaires à son fonctionnement (session, sécurité des formulaires). Aucun cookie publicitaire ou de mesure d'audience tierce n'est déposé.</p>
            </div>
        </section>
    @endif
@endsection
