<x-filament-widgets::widget>
    @include('filament.partials.admin-styles')
    <x-filament::section icon="heroicon-o-server-stack" heading="État du système" :description="'PHP '.$environment['PHP'].' · Laravel '.$environment['Laravel'].' · '.$environment['Base de données']">
        <x-slot name="afterHeader">
            <x-filament::button tag="a" :href="$url" size="sm" color="gray" icon="heroicon-o-wrench-screwdriver">Maintenance & mises à jour</x-filament::button>
        </x-slot>
        <div class="imr-kpis">
            <div class="imr-kpi">
                <span class="imr-kpi__label">Site public</span>
                <span class="imr-kpi__value {{ $maintenance ? 'is-warn' : 'is-ok' }}" style="font-size: 20px">{{ $maintenance ? 'En maintenance' : 'En ligne' }}</span>
            </div>
            <div class="imr-kpi">
                <span class="imr-kpi__label">Contrôles de santé</span>
                <span class="imr-kpi__value {{ $failing->isEmpty() ? 'is-ok' : 'is-warn' }}" style="font-size: 20px">{{ count($checks) - $failing->count() }}/{{ count($checks) }}</span>
                @if ($failing->isNotEmpty())<span class="imr-kpi__hint">{{ $failing->keys()->first() }} : {{ $failing->first()[1] }}</span>@endif
            </div>
            <div class="imr-kpi">
                <span class="imr-kpi__label">Dernière sauvegarde</span>
                <span class="imr-kpi__value {{ $lastBackup && $lastBackup['date']->gt(now()->subDays(2)) ? 'is-ok' : 'is-warn' }}" style="font-size: 20px">{{ $lastBackup ? $lastBackup['date']->diffForHumans() : 'Aucune' }}</span>
            </div>
            <div class="imr-kpi">
                <span class="imr-kpi__label">Version du site</span>
                <span class="imr-kpi__value" style="font-size: 20px">v{{ $environment['Version du site'] }}</span>
                <span class="imr-kpi__hint">Filament {{ $environment['Filament'] }}</span>
            </div>
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
