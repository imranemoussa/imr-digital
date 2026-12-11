<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum ChangeType: string implements HasLabel
{
    case Added = 'added';
    case Improved = 'improved';
    case Fixed = 'fixed';
    case Security = 'security';

    public function getLabel(): string
    {
        return match ($this) {
            self::Added => 'Nouveauté',
            self::Improved => 'Amélioration',
            self::Fixed => 'Correction',
            self::Security => 'Sécurité',
        };
    }
}
