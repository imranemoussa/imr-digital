<x-filament-widgets::widget>
    @include('filament.partials.admin-styles')
    <div class="imr-welcome">
        <div style="position: relative; z-index: 1">
            <h2>{{ $greeting }} {{ $name }} 👋</h2>
            <p>Voici l'essentiel de l'activité d'IMR Digital — {{ now()->translatedFormat('l d F Y') }}.</p>
        </div>
        <div class="imr-welcome__links">
            @if (! is_null($newDemos))
                <a href="{{ \App\Filament\Resources\DemoRequests\DemoRequestResource::getUrl('index') }}">
                    <x-filament::icon icon="heroicon-o-presentation-chart-line" />Demandes de démo @if ($newDemos)<b>{{ $newDemos }}</b>@endif
                </a>
            @endif
            @if (! is_null($unread))
                <a href="{{ \App\Filament\Resources\ContactMessages\ContactMessageResource::getUrl('index') }}">
                    <x-filament::icon icon="heroicon-o-envelope" />Messages @if ($unread)<b>{{ $unread }}</b>@endif
                </a>
            @endif
            @if (! is_null($pendingReleases))
                <a href="{{ \App\Filament\Resources\ProductReleases\ProductReleaseResource::getUrl('index') }}">
                    <x-filament::icon icon="heroicon-o-rocket-launch" />Mises à jour @if ($pendingReleases)<b>{{ $pendingReleases }}</b>@endif
                </a>
            @endif
            <a href="{{ url('/') }}" target="_blank" rel="noopener">
                <x-filament::icon icon="heroicon-o-arrow-top-right-on-square" />Voir le site
            </a>
        </div>
    </div>
</x-filament-widgets::widget>
