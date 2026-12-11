@props(['client'])
@php
    $words = preg_split('/\s+/', trim($client->name));
    $initials = mb_strtoupper(mb_substr($words[0], 0, 1).(isset($words[1]) ? mb_substr($words[1], 0, 1) : ''));
@endphp
<span {{ $attributes->class('client-logo') }} title="{{ $client->name }}">
    @if ($client->logo)
        <img src="{{ $client->logoUrl() }}" alt="{{ $client->name }}" loading="lazy">
    @else
        <span class="client-logo__mark" aria-hidden="true">{{ $initials }}</span>
        <span class="client-logo__name">{{ $client->name }}</span>
    @endif
</span>
