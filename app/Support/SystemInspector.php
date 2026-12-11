<?php

namespace App\Support;

use Composer\InstalledVersions;
use Illuminate\Database\Migrations\Migrator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Process;
use Throwable;

/**
 * État technique de l'application, affiché dans Système › Maintenance & mises à jour.
 */
class SystemInspector
{
    public const OUTDATED_CACHE_KEY = 'system.outdated-packages';

    /**
     * @return array<string, string>
     */
    public function environment(): array
    {
        return [
            'Version du site' => config('company.version'),
            'Environnement' => app()->environment(),
            'PHP' => PHP_VERSION,
            'Laravel' => app()->version(),
            'Filament' => $this->packageVersion('filament/filament'),
            'Base de données' => $this->databaseLabel(),
            'Cache' => config('cache.default'),
            'Files d\'attente' => config('queue.default'),
            'Fuseau horaire' => config('app.timezone'),
        ];
    }

    /**
     * Contrôles de santé : [libellé => [ok, détail]].
     *
     * @return array<string, array{bool, string}>
     */
    public function healthChecks(): array
    {
        $checks = [];

        try {
            DB::connection()->getPdo();
            $checks['Connexion à la base de données'] = [true, 'Opérationnelle'];
        } catch (Throwable $e) {
            $checks['Connexion à la base de données'] = [false, $e->getMessage()];
        }

        $pending = $this->pendingMigrations();
        $checks['Migrations'] = [$pending === [], $pending === [] ? 'Schéma à jour' : count($pending).' migration(s) en attente'];

        $checks['Mode débogage'] = [! config('app.debug') || ! app()->isProduction(), config('app.debug') ? 'Activé'.(app()->isProduction() ? ' — à désactiver en production' : ' (développement)') : 'Désactivé'];
        $checks['Lien de stockage public'] = [is_link(public_path('storage')) || is_dir(public_path('storage')), is_link(public_path('storage')) ? 'Présent' : 'Absent — les images téléversées ne s\'affichent pas'];
        $checks['Dossier storage inscriptible'] = [is_writable(storage_path('framework')), is_writable(storage_path('framework')) ? 'Oui' : 'Non'];
        $checks['Envoi d\'e-mails'] = [config('mail.default') !== 'log', config('mail.default') === 'log' ? 'Les e-mails sont seulement journalisés' : 'Transport : '.config('mail.default')];

        $failed = $this->failedJobsCount();
        $checks['Tâches en échec'] = [$failed === 0, $failed === 0 ? 'Aucune' : $failed.' tâche(s) en échec'];

        $checks['Cache de configuration'] = [app()->configurationIsCached() || ! app()->isProduction(), app()->configurationIsCached() ? 'Optimisé' : 'Non optimisé'];

        return $checks;
    }

    /**
     * @return list<string>
     */
    public function pendingMigrations(): array
    {
        try {
            /** @var Migrator $migrator */
            $migrator = app('migrator');

            if (! $migrator->repositoryExists()) {
                return ['(table des migrations absente)'];
            }

            $files = $migrator->getMigrationFiles([database_path('migrations')]);
            $ran = $migrator->getRepository()->getRan();

            return array_values(array_diff(array_keys($files), $ran));
        } catch (Throwable) {
            return [];
        }
    }

    public function failedJobsCount(): int
    {
        try {
            return DB::table(config('queue.failed.table', 'failed_jobs'))->count();
        } catch (Throwable) {
            return 0;
        }
    }

    public function queuedJobsCount(): int
    {
        try {
            return DB::table(config('queue.connections.database.table', 'jobs'))->count();
        } catch (Throwable) {
            return 0;
        }
    }

    /**
     * @return array{used: string, free: string, percent: int, uploads: string}
     */
    public function disk(): array
    {
        $total = @disk_total_space(storage_path()) ?: 0;
        $free = @disk_free_space(storage_path()) ?: 0;

        return [
            'used' => $this->humanSize($total - $free),
            'free' => $this->humanSize($free),
            'percent' => $total > 0 ? (int) round(($total - $free) / $total * 100) : 0,
            'uploads' => $this->humanSize($this->directorySize(storage_path('app/public'))),
        ];
    }

    /**
     * Dernières lignes du journal d'erreurs.
     */
    public function logTail(int $lines = 60): string
    {
        $file = storage_path('logs/laravel.log');

        if (! is_file($file)) {
            return '';
        }

        $content = File::lines($file)->filter()->take(-$lines)->implode("\n");

        return mb_substr($content, -20000);
    }

    public function logSize(): string
    {
        $file = storage_path('logs/laravel.log');

        return is_file($file) ? $this->humanSize(filesize($file)) : '0 o';
    }

    /**
     * Vérifie les mises à jour des dépendances directes (composer outdated).
     *
     * @return array{checked_at: string, packages: list<array<string, string>>, error: ?string}
     */
    public function checkOutdatedPackages(): array
    {
        $result = Process::path(base_path())
            ->timeout(120)
            ->env(['COMPOSER_HOME' => storage_path('app/composer'), 'HOME' => storage_path('app')])
            ->run(['composer', 'outdated', '--direct', '--format=json', '--no-interaction', '--no-ansi']);

        $data = [
            'checked_at' => now()->toDateTimeString(),
            'packages' => [],
            'error' => null,
        ];

        if (! $result->successful() && trim($result->output()) === '') {
            $data['error'] = trim($result->errorOutput()) ?: 'Composer est indisponible sur ce serveur.';
        } else {
            $json = json_decode($result->output(), true);
            $data['packages'] = collect($json['installed'] ?? [])->map(fn (array $package) => [
                'name' => $package['name'],
                'version' => $package['version'],
                'latest' => $package['latest'] ?? '?',
                'status' => $package['latest-status'] ?? 'unknown',
                'description' => $package['description'] ?? '',
            ])->values()->all();
        }

        Cache::forever(self::OUTDATED_CACHE_KEY, $data);

        return $data;
    }

    /**
     * @return array{checked_at: string, packages: list<array<string, string>>, error: ?string}|null
     */
    public function lastOutdatedCheck(): ?array
    {
        return Cache::get(self::OUTDATED_CACHE_KEY);
    }

    public function humanSize(int|float $bytes): string
    {
        $units = ['o', 'Ko', 'Mo', 'Go', 'To'];
        $i = 0;

        while ($bytes >= 1024 && $i < count($units) - 1) {
            $bytes /= 1024;
            $i++;
        }

        return round($bytes, $i > 1 ? 1 : 0).' '.$units[$i];
    }

    protected function directorySize(string $path): int
    {
        if (! is_dir($path)) {
            return 0;
        }

        $size = 0;
        foreach (new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($path, \FilesystemIterator::SKIP_DOTS)) as $file) {
            $size += $file->getSize();
        }

        return $size;
    }

    protected function packageVersion(string $package): string
    {
        try {
            return ltrim((string) InstalledVersions::getPrettyVersion($package), 'v');
        } catch (Throwable) {
            return '—';
        }
    }

    protected function databaseLabel(): string
    {
        $connection = config('database.default');

        try {
            $version = DB::connection()->getPdo()->getAttribute(\PDO::ATTR_SERVER_VERSION);
        } catch (Throwable) {
            $version = null;
        }

        return trim(ucfirst((string) $connection).' '.($version ? strtok((string) $version, '-') : ''));
    }
}
