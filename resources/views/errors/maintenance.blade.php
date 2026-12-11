@extends('errors.layout')
@section('code', 'MAINTENANCE EN COURS')
@section('title', 'Nous améliorons notre site')
@section('message'){{ $message ?: 'Une mise à jour est en cours. Le site sera de nouveau disponible très bientôt. Merci de votre patience.' }}@if ($until) Retour prévu : {{ $until }}.@endif @endsection
@section('actions')
    <a href="mailto:{{ company('email') }}" class="btn btn--ghost-light">{{ company('email') }}</a>
@endsection
