<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum ReleaseType: string implements HasColor, HasLabel
{
    case Major = 'major';
    case Minor = 'minor';
    case Patch = 'patch';
    case Security = 'security';

    public function getLabel(): string
    {
        return match ($this) {
            self::Major => 'Version majeure',
            self::Minor => 'Évolution',
            self::Patch => 'Correctif',
            self::Security => 'Sécurité',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Major => 'primary',
            self::Minor => 'info',
            self::Patch => 'gray',
            self::Security => 'danger',
        };
    }
}
