<?php

namespace App\Support;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Process;
use RuntimeException;

/**
 * Sauvegardes de la base de données (MySQL via mysqldump, ou copie du fichier SQLite),
 * stockées dans storage/app/private/backups et compressées en gzip.
 */
class BackupManager
{
    public function directory(): string
    {
        $dir = storage_path('app/private/backups');
        File::ensureDirectoryExists($dir);

        return $dir;
    }

    public function create(): string
    {
        $connection = config('database.default');
        $config = config("database.connections.{$connection}");
        $name = 'sauvegarde-'.now()->format('Y-m-d_His');

        if ($config['driver'] === 'sqlite') {
            $target = $this->directory()."/{$name}.sqlite.gz";
            file_put_contents($target, gzencode((string) file_get_contents($config['database']), 9));

            return basename($target);
        }

        if (! in_array($config['driver'], ['mysql', 'mariadb'], true)) {
            throw new RuntimeException("Sauvegarde non prise en charge pour le pilote « {$config['driver']} ».");
        }

        $sql = $this->directory()."/{$name}.sql";
        $result = Process::timeout(600)
            ->env(['MYSQL_PWD' => (string) $config['password']])
            ->run([
                $this->dumpBinary(), '--single-transaction', '--quick', '--routines', '--no-tablespaces', '--skip-ssl',
                '-h', (string) $config['host'], '-P', (string) $config['port'], '-u', (string) $config['username'],
                (string) $config['database'], '--result-file='.$sql,
            ]);

        if (! $result->successful()) {
            @unlink($sql);

            throw new RuntimeException('mysqldump a échoué : '.trim($result->errorOutput()));
        }

        file_put_contents("{$sql}.gz", gzencode((string) file_get_contents($sql), 9));
        unlink($sql);

        return basename("{$sql}.gz");
    }

    protected function dumpBinary(): string
    {
        foreach (['mariadb-dump', 'mysqldump'] as $binary) {
            if (Process::run(['sh', '-c', "command -v {$binary}"])->successful()) {
                return $binary;
            }
        }

        return 'mysqldump';
    }

    /**
     * @return Collection<int, array{name: string, size: string, date: \Illuminate\Support\Carbon}>
     */
    public function list(): Collection
    {
        $inspector = app(SystemInspector::class);

        return collect(File::files($this->directory()))
            ->filter(fn ($file) => str_starts_with($file->getFilename(), 'sauvegarde-'))
            ->map(fn ($file) => [
                'name' => $file->getFilename(),
                'size' => $inspector->humanSize($file->getSize()),
                'date' => \Illuminate\Support\Carbon::createFromTimestamp($file->getMTime()),
            ])
            ->sortByDesc('date')
            ->values();
    }

    public function path(string $name): string
    {
        $name = basename($name);
        $path = $this->directory().'/'.$name;

        if (! str_starts_with($name, 'sauvegarde-') || ! is_file($path)) {
            throw new RuntimeException('Sauvegarde introuvable.');
        }

        return $path;
    }

    public function delete(string $name): void
    {
        unlink($this->path($name));
    }

    /**
     * Ne garde que les N sauvegardes les plus récentes.
     */
    public function prune(int $keep = 14): int
    {
        $old = $this->list()->slice($keep);
        $old->each(fn (array $backup) => $this->delete($backup['name']));

        return $old->count();
    }
}
