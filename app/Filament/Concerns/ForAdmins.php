<?php

namespace App\Filament\Concerns;

/** Réservé aux administrateurs. */
trait ForAdmins
{
    public static function canViewAny(): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }

    public static function canAccess(): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }
}
