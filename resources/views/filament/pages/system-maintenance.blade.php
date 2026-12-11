<x-filament-panels::page>
    @include('filament.partials.admin-styles')

    @if ($maintenance)
        <div class="imr-banner imr-banner--warning">
            <x-filament::icon icon="heroicon-o-pause-circle" class="imr-banner__icon" />
            <div>
                <strong>Le site public est en maintenance.</strong>
                Les visiteurs voient la page de maintenance{{ $maintenanceMessage ? ' : « '.$maintenanceMessage.' »' : '.' }}
            </div>
            {{ $this->toggleMaintenanceAction }}
        </div>
    @endif

    <div class="imr-kpis">
        @php
            $okCount = collect($checks)->filter(fn ($check) => $check[0])->count();
            $total = count($checks);
        @endphp
        <div class="imr-kpi">
            <span class="imr-kpi__label">Santé du système</span>
            <span class="imr-kpi__value {{ $okCount === $total ? 'is-ok' : 'is-warn' }}">{{ $okCount }}/{{ $total }}</span>
            <span class="imr-kpi__hint">contrôles réussis</span>
        </div>
        <div class="imr-kpi">
            <span class="imr-kpi__label">Mises à jour logicielles</span>
            <span class="imr-kpi__value {{ $releases->isEmpty() ? 'is-ok' : 'is-warn' }}">{{ $releases->count() }}</span>
            <span class="imr-kpi__hint">version(s) à déployer</span>
        </div>
        <div class="imr-kpi">
            <span class="imr-kpi__label">Espace disque</span>
            <span class="imr-kpi__value {{ $disk['percent'] < 85 ? 'is-ok' : 'is-danger' }}">{{ $disk['percent'] }} %</span>
            <span class="imr-kpi__hint">{{ $disk['free'] }} libres · fichiers : {{ $disk['uploads'] }}</span>
            <span class="imr-progress"><i style="width: {{ $disk['percent'] }}%"></i></span>
        </div>
        <div class="imr-kpi">
            <span class="imr-kpi__label">Files d'attente</span>
            <span class="imr-kpi__value {{ $failed === 0 ? 'is-ok' : 'is-danger' }}">{{ $queued }}</span>
            <span class="imr-kpi__hint">en attente · {{ $failed }} en échec</span>
        </div>
    </div>

    <div class="imr-grid">
        {{-- Santé --}}
        <x-filament::section icon="heroicon-o-heart" heading="Contrôles de santé" description="Vérifications automatiques de la configuration.">
            <ul class="imr-list">
                @foreach ($checks as $label => [$ok, $detail])
                    <li>
                        <span class="imr-dot {{ $ok ? 'is-ok' : 'is-warn' }}"></span>
                        <span class="imr-list__label">{{ $label }}</span>
                        <span class="imr-list__value">{{ $detail }}</span>
                    </li>
                @endforeach
            </ul>
            @if (! is_link(public_path('storage')))
                <div class="imr-actions">{{ $this->storageLinkAction }}</div>
            @endif
            @if ($failed > 0)
                <div class="imr-actions">{{ $this->retryFailedJobsAction }}</div>
            @endif
        </x-filament::section>

        {{-- Environnement --}}
        <x-filament::section icon="heroicon-o-cpu-chip" heading="Environnement" description="Versions des composants du serveur.">
            <ul class="imr-list">
                @foreach ($environment as $label => $value)
                    <li><span class="imr-list__label">{{ $label }}</span><span class="imr-list__value imr-mono">{{ $value }}</span></li>
                @endforeach
            </ul>
            <div class="imr-actions">
                {{ $this->clearCacheAction }}
                {{ $this->optimizeAction }}
            </div>
        </x-filament::section>
    </div>

    {{-- Mises à jour --}}
    <x-filament::section icon="heroicon-o-arrow-up-circle" heading="Mises à jour à faire" description="Base de données, dépendances du site et versions des logiciels.">
        <div class="imr-grid imr-grid--3">
            <div class="imr-card">
                <div class="imr-card__head">
                    <strong>Schéma de la base</strong>
                    @if ($pendingMigrations)
                        <x-filament::badge color="danger">{{ count($pendingMigrations) }} en attente</x-filament::badge>
                    @else
                        <x-filament::badge color="success">À jour</x-filament::badge>
                    @endif
                </div>
                @if ($pendingMigrations)
                    <ul class="imr-mono-list">
                        @foreach ($pendingMigrations as $migration)<li>{{ $migration }}</li>@endforeach
                    </ul>
                    <div class="imr-actions">{{ $this->migrateAction }}</div>
                @else
                    <p class="imr-muted">Toutes les migrations ont été appliquées.</p>
                @endif
            </div>

            <div class="imr-card">
                <div class="imr-card__head">
                    <strong>Dépendances (Composer)</strong>
                    @if ($outdated && ! $outdated['error'])
                        <x-filament::badge :color="count($outdated['packages']) ? 'warning' : 'success'">
                            {{ count($outdated['packages']) ? count($outdated['packages']).' disponible(s)' : 'À jour' }}
                        </x-filament::badge>
                    @endif
                </div>
                @if ($outdated)
                    @if ($outdated['error'])
                        <p class="imr-muted">{{ \Illuminate\Support\Str::limit($outdated['error'], 200) }}</p>
                    @elseif ($outdated['packages'])
                        <ul class="imr-list imr-list--compact">
                            @foreach ($outdated['packages'] as $package)
                                <li>
                                    <span class="imr-list__label imr-mono">{{ $package['name'] }}</span>
                                    <span class="imr-list__value imr-mono">{{ $package['version'] }} → <b class="{{ $package['status'] === 'semver-safe-update' ? 'is-ok' : 'is-warn' }}">{{ $package['latest'] }}</b></span>
                                </li>
                            @endforeach
                        </ul>
                        <p class="imr-muted imr-small">Appliquer avec <code>composer update</code> puis redéployer l'image Docker.</p>
                    @else
                        <p class="imr-muted">Toutes les dépendances directes sont à jour.</p>
                    @endif
                    <p class="imr-muted imr-small">Dernière vérification : {{ \Illuminate\Support\Carbon::parse($outdated['checked_at'])->diffForHumans() }}</p>
                @else
                    <p class="imr-muted">Aucune vérification effectuée pour le moment.</p>
                @endif
                <div class="imr-actions">{{ $this->checkUpdatesAction }}</div>
            </div>

            <div class="imr-card">
                <div class="imr-card__head">
                    <strong>Versions des logiciels</strong>
                    <x-filament::badge :color="$releases->isEmpty() ? 'success' : 'warning'">{{ $releases->count() }} à venir</x-filament::badge>
                </div>
                @if ($releases->isNotEmpty())
                    <ul class="imr-list imr-list--compact">
                        @foreach ($releases->take(6) as $release)
                            <li>
                                <span class="imr-list__label"><i class="imr-swatch" style="background: {{ $release->product->color }}"></i>{{ $release->product->name }} <span class="imr-mono">v{{ $release->version }}</span></span>
                                <span class="imr-list__value">
                                    <x-filament::badge :color="$release->isOverdue() ? 'danger' : $release->status->getColor()" size="sm">
                                        {{ $release->isOverdue() ? 'En retard' : $release->status->getLabel() }}
                                    </x-filament::badge>
                                </span>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="imr-muted">Aucune version planifiée.</p>
                @endif
                <div class="imr-actions">
                    <x-filament::button tag="a" :href="\App\Filament\Resources\ProductReleases\ProductReleaseResource::getUrl('index')" color="gray" size="sm" icon="heroicon-o-rocket-launch">Feuille de route</x-filament::button>
                </div>
            </div>
        </div>
    </x-filament::section>

    {{-- Sauvegardes --}}
    <x-filament::section icon="heroicon-o-archive-box" heading="Sauvegardes de la base de données" description="Une sauvegarde est créée chaque nuit à 2 h (14 conservées) et avant chaque migration.">
        <x-slot name="afterHeader">{{ $this->backupAction }}</x-slot>
        @if ($backups->isEmpty())
            <p class="imr-muted">Aucune sauvegarde pour le moment.</p>
        @else
            <table class="imr-table">
                <thead><tr><th>Fichier</th><th>Date</th><th>Taille</th><th></th></tr></thead>
                <tbody>
                    @foreach ($backups as $backup)
                        <tr>
                            <td class="imr-mono">{{ $backup['name'] }}</td>
                            <td>{{ $backup['date']->format('d/m/Y H:i') }} <span class="imr-muted">· {{ $backup['date']->diffForHumans() }}</span></td>
                            <td>{{ $backup['size'] }}</td>
                            <td class="imr-table__actions">
                                {{ ($this->downloadBackupAction)(['name' => $backup['name']]) }}
                                {{ ($this->deleteBackupAction)(['name' => $backup['name']]) }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </x-filament::section>

    {{-- Journal --}}
    <x-filament::section icon="heroicon-o-command-line" heading="Journal d'erreurs" :description="'storage/logs/laravel.log · '.$logSize" collapsible collapsed>
        <x-slot name="afterHeader">{{ $this->clearLogAction }}</x-slot>
        @if ($logTail)
            <pre class="imr-log">{{ $logTail }}</pre>
        @else
            <p class="imr-muted">Le journal est vide. Aucune erreur enregistrée.</p>
        @endif
    </x-filament::section>
</x-filament-panels::page>
