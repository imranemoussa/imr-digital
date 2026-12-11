<?php

namespace App\Filament\Concerns;

/** Réservé aux administrateurs et commerciaux. */
trait ForSalesTeam
{
    public static function canViewAny(): bool
    {
        return auth()->user()?->canManageSales() ?? false;
    }
}
