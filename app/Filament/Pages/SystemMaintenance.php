<?php

namespace App\Filament\Pages;

use App\Filament\Concerns\ForAdmins;
use App\Models\ActivityLog;
use App\Models\ProductRelease;
use App\Models\Setting;
use App\Support\BackupManager;
use App\Support\SystemInspector;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Throwable;
use UnitEnum;

/**
 * Tableau de bord technique : santé du serveur, mises à jour (schéma, dépendances,
 * logiciels), maintenance du site, caches, sauvegardes et journaux.
 */
class SystemMaintenance extends Page
{
    use ForAdmins;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedServerStack;

    protected static string|UnitEnum|null $navigationGroup = 'Système';

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationLabel = 'Maintenance & mises à jour';

    protected static ?string $title = 'Maintenance & mises à jour';

    protected string $view = 'filament.pages.system-maintenance';

    public static function getNavigationBadge(): ?string
    {
        $issues = count(app(SystemInspector::class)->pendingMigrations()) + (setting('maintenance_enabled') ? 1 : 0);

        return $issues > 0 ? (string) $issues : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'danger';
    }

    public function getSubheading(): ?string
    {
        return 'Surveillez l\'état du site, appliquez les mises à jour et gérez les sauvegardes.';
    }

    /**
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        $inspector = app(SystemInspector::class);

        return [
            'environment' => $inspector->environment(),
            'checks' => $inspector->healthChecks(),
            'pendingMigrations' => $inspector->pendingMigrations(),
            'disk' => $inspector->disk(),
            'queued' => $inspector->queuedJobsCount(),
            'failed' => $inspector->failedJobsCount(),
            'outdated' => $inspector->lastOutdatedCheck(),
            'backups' => app(BackupManager::class)->list(),
            'logTail' => $inspector->logTail(),
            'logSize' => $inspector->logSize(),
            'maintenance' => (bool) setting('maintenance_enabled'),
            'maintenanceMessage' => setting('maintenance_message'),
            'releases' => ProductRelease::query()->pending()->with('product')->orderBy('planned_for')->get(),
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            $this->toggleMaintenanceAction(),
            Action::make('refresh')->label('Actualiser')->icon(Heroicon::OutlinedArrowPath)->color('gray')->action(fn () => null),
        ];
    }

    public function toggleMaintenanceAction(): Action
    {
        $enabled = (bool) setting('maintenance_enabled');

        return Action::make('toggleMaintenance')
            ->label($enabled ? 'Remettre le site en ligne' : 'Activer la maintenance')
            ->icon($enabled ? Heroicon::OutlinedPlayCircle : Heroicon::OutlinedPauseCircle)
            ->color($enabled ? 'success' : 'warning')
            ->modalHeading($enabled ? 'Remettre le site public en ligne ?' : 'Mettre le site public en maintenance ?')
            ->modalDescription($enabled ? null : 'Les visiteurs verront une page de maintenance. L\'administration reste accessible et les utilisateurs connectés continuent de voir le site.')
            ->schema($enabled ? [] : [
                Textarea::make('message')->label('Message affiché aux visiteurs')->default(setting('maintenance_message'))->rows(3)->placeholder('Une mise à jour est en cours…'),
                DateTimePicker::make('until')->label('Retour prévu (optionnel)')->native(false)->seconds(false),
            ])
            ->requiresConfirmation($enabled)
            ->action(function (array $data) use ($enabled) {
                Setting::store([
                    'maintenance_enabled' => ! $enabled,
                    'maintenance_message' => $enabled ? setting('maintenance_message') : ($data['message'] ?? null),
                    'maintenance_until' => $enabled ? null : (isset($data['until']) ? \Illuminate\Support\Carbon::parse($data['until'])->translatedFormat('d F Y à H:i') : null),
                ]);
                ActivityLog::record('system', $enabled ? 'Site public remis en ligne' : 'Site public mis en maintenance');
                Notification::make()->title($enabled ? 'Le site est de nouveau en ligne' : 'Le site public est en maintenance')->success()->send();
            });
    }

    public function migrateAction(): Action
    {
        return Action::make('migrate')
            ->label('Appliquer les migrations')
            ->icon(Heroicon::OutlinedCircleStack)
            ->requiresConfirmation()
            ->modalDescription('Une sauvegarde de la base est créée automatiquement avant l\'application des migrations.')
            ->action(function () {
                try {
                    app(BackupManager::class)->create();
                    Artisan::call('migrate', ['--force' => true]);
                    ActivityLog::record('system', 'Migrations de la base de données appliquées', ['output' => trim(Artisan::output())]);
                    Notification::make()->title('Base de données à jour')->body(trim(Artisan::output()))->success()->send();
                } catch (Throwable $e) {
                    Notification::make()->title('Échec des migrations')->body($e->getMessage())->danger()->persistent()->send();
                }
            });
    }

    public function checkUpdatesAction(): Action
    {
        return Action::make('checkUpdates')
            ->label('Vérifier les mises à jour')
            ->icon(Heroicon::OutlinedMagnifyingGlass)
            ->color('gray')
            ->action(function () {
                $result = app(SystemInspector::class)->checkOutdatedPackages();

                if ($result['error']) {
                    Notification::make()->title('Vérification impossible')->body($result['error'])->warning()->send();

                    return;
                }

                $count = count($result['packages']);
                Notification::make()
                    ->title($count === 0 ? 'Toutes les dépendances sont à jour' : "{$count} mise(s) à jour disponible(s)")
                    ->{$count === 0 ? 'success' : 'warning'}()
                    ->send();
            });
    }

    public function clearCacheAction(): Action
    {
        return Action::make('clearCache')
            ->label('Vider les caches')
            ->icon(Heroicon::OutlinedTrash)
            ->color('gray')
            ->action(function () {
                Artisan::call('optimize:clear');
                ActivityLog::record('system', 'Caches vidés');
                Notification::make()->title('Caches vidés')->body('Configuration, routes, vues et données en cache ont été réinitialisées.')->success()->send();
            });
    }

    public function optimizeAction(): Action
    {
        return Action::make('optimize')
            ->label('Optimiser')
            ->icon(Heroicon::OutlinedBolt)
            ->color('gray')
            ->action(function () {
                try {
                    Artisan::call('optimize');
                    Artisan::call('filament:optimize');
                    ActivityLog::record('system', 'Application optimisée');
                    Notification::make()->title('Application optimisée')->body('Configuration, routes, vues et composants mis en cache.')->success()->send();
                } catch (Throwable $e) {
                    Notification::make()->title('Échec de l\'optimisation')->body($e->getMessage())->danger()->send();
                }
            });
    }

    public function storageLinkAction(): Action
    {
        return Action::make('storageLink')
            ->label('Créer le lien de stockage')
            ->icon(Heroicon::OutlinedLink)
            ->color('gray')
            ->action(function () {
                Artisan::call('storage:link', ['--force' => true]);
                Notification::make()->title('Lien de stockage créé')->success()->send();
            });
    }

    public function retryFailedJobsAction(): Action
    {
        return Action::make('retryFailedJobs')
            ->label('Relancer les tâches en échec')
            ->icon(Heroicon::OutlinedArrowPath)
            ->color('gray')
            ->action(function () {
                Artisan::call('queue:retry', ['id' => ['all']]);
                Notification::make()->title('Tâches relancées')->success()->send();
            });
    }

    public function backupAction(): Action
    {
        return Action::make('backup')
            ->label('Nouvelle sauvegarde')
            ->icon(Heroicon::OutlinedArchiveBoxArrowDown)
            ->action(function () {
                try {
                    $name = app(BackupManager::class)->create();
                    ActivityLog::record('system', 'Sauvegarde créée : '.$name);
                    Notification::make()->title('Sauvegarde créée')->body($name)->success()->send();
                } catch (Throwable $e) {
                    Notification::make()->title('Échec de la sauvegarde')->body($e->getMessage())->danger()->persistent()->send();
                }
            });
    }

    public function downloadBackupAction(): Action
    {
        return Action::make('downloadBackup')
            ->label('Télécharger')
            ->icon(Heroicon::OutlinedArrowDownTray)
            ->iconButton()
            ->color('gray')
            ->action(function (array $arguments): BinaryFileResponse {
                ActivityLog::record('system', 'Sauvegarde téléchargée : '.basename($arguments['name']));

                return response()->download(app(BackupManager::class)->path($arguments['name']));
            });
    }

    public function deleteBackupAction(): Action
    {
        return Action::make('deleteBackup')
            ->label('Supprimer')
            ->icon(Heroicon::OutlinedTrash)
            ->iconButton()
            ->color('danger')
            ->requiresConfirmation()
            ->action(function (array $arguments) {
                app(BackupManager::class)->delete($arguments['name']);
                ActivityLog::record('system', 'Sauvegarde supprimée : '.basename($arguments['name']));
                Notification::make()->title('Sauvegarde supprimée')->success()->send();
            });
    }

    public function clearLogAction(): Action
    {
        return Action::make('clearLog')
            ->label('Vider le journal')
            ->icon(Heroicon::OutlinedTrash)
            ->color('gray')
            ->size('sm')
            ->requiresConfirmation()
            ->action(function () {
                File::put(storage_path('logs/laravel.log'), '');
                ActivityLog::record('system', 'Journal d\'erreurs vidé');
                Notification::make()->title('Journal vidé')->success()->send();
            });
    }
}
