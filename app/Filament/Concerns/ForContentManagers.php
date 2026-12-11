<?php

namespace App\Filament\Concerns;

/** Réservé aux administrateurs et éditeurs. */
trait ForContentManagers
{
    public static function canViewAny(): bool
    {
        return auth()->user()?->canManageContent() ?? false;
    }
}
