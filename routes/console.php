<?php

use App\Support\BackupManager;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('backup:run {--keep=14}', function (BackupManager $backups) {
    $name = $backups->create();
    $pruned = $backups->prune((int) $this->option('keep'));
    $this->info("Sauvegarde créée : {$name}".($pruned ? " ({$pruned} ancienne(s) supprimée(s))" : ''));
})->purpose('Sauvegarde la base de données et ne conserve que les plus récentes');

Artisan::command('site:install', function () {
    if (\App\Models\Product::query()->exists()) {
        $this->info('Contenu déjà présent : installation ignorée.');

        return;
    }

    $this->call('db:seed', ['--force' => true]);
})->purpose('Charge le contenu initial (logiciels, services, compte admin) si la base est vide');

// Sauvegarde quotidienne de la base, à 2 h du matin.
Schedule::command('backup:run')->dailyAt('02:00')->withoutOverlapping();

// Purge des tâches en échec de plus de 30 jours.
Schedule::command('queue:prune-failed --hours=720')->weekly();
