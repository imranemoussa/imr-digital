<?php

namespace App\Filament\Widgets;

use App\Filament\Pages\SystemMaintenance;
use App\Support\BackupManager;
use App\Support\SystemInspector;
use Filament\Widgets\Widget;

class SystemStatus extends Widget
{
    protected static bool $isLazy = false;

    protected static ?int $sort = 6;

    protected int|string|array $columnSpan = 'full';

    protected string $view = 'filament.widgets.system-status';

    public static function canView(): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        $inspector = app(SystemInspector::class);
        $checks = $inspector->healthChecks();
        $backup = app(BackupManager::class)->list()->first();

        return [
            'checks' => $checks,
            'failing' => collect($checks)->reject(fn ($check) => $check[0]),
            'environment' => $inspector->environment(),
            'lastBackup' => $backup,
            'maintenance' => (bool) setting('maintenance_enabled'),
            'url' => SystemMaintenance::getUrl(),
        ];
    }
}
