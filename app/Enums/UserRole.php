<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasDescription;
use Filament\Support\Contracts\HasLabel;

enum UserRole: string implements HasColor, HasDescription, HasLabel
{
    case Admin = 'admin';
    case Editor = 'editor';
    case Sales = 'sales';

    public function getLabel(): string
    {
        return match ($this) {
            self::Admin => 'Administrateur',
            self::Editor => 'Éditeur',
            self::Sales => 'Commercial',
        };
    }

    public function getDescription(): string
    {
        return match ($this) {
            self::Admin => 'Accès complet, y compris système, utilisateurs et maintenance.',
            self::Editor => 'Contenus du site : logiciels, versions, clients, articles.',
            self::Sales => 'Demandes de démo et messages de contact.',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Admin => 'danger',
            self::Editor => 'primary',
            self::Sales => 'info',
        };
    }
}
