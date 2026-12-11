@props(['title', 'eyebrow' => null, 'lead' => null, 'crumbs' => []])
<section class="page-hero">
    <div class="container">
        @if ($crumbs)
            <nav class="breadcrumb" aria-label="Fil d'Ariane">
                <a href="{{ route('home') }}">Accueil</a>
                @foreach ($crumbs as $label => $url)
                    <x-glyph name="chevron-right" />
                    @if ($url)<a href="{{ $url }}">{{ $label }}</a>@else<span aria-current="page">{{ $label }}</span>@endif
                @endforeach
            </nav>
        @endif
        @if ($eyebrow)<p class="eyebrow">{{ $eyebrow }}</p>@endif
        <h1 class="h1">{{ $title }}</h1>
        @if ($lead)<p class="lead">{{ $lead }}</p>@endif
        {{ $slot }}
    </div>
</section>
