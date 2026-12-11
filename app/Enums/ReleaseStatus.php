<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Filament\Support\Icons\Heroicon;

enum ReleaseStatus: string implements HasColor, HasIcon, HasLabel
{
    case Planned = 'planned';
    case InProgress = 'in_progress';
    case Testing = 'testing';
    case Released = 'released';

    public function getLabel(): string
    {
        return match ($this) {
            self::Planned => 'Planifiée',
            self::InProgress => 'En développement',
            self::Testing => 'En recette',
            self::Released => 'Déployée',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Planned => 'gray',
            self::InProgress => 'warning',
            self::Testing => 'info',
            self::Released => 'success',
        };
    }

    public function getIcon(): Heroicon
    {
        return match ($this) {
            self::Planned => Heroicon::OutlinedCalendarDays,
            self::InProgress => Heroicon::OutlinedCodeBracket,
            self::Testing => Heroicon::OutlinedBeaker,
            self::Released => Heroicon::OutlinedCheckBadge,
        };
    }

    /**
     * @return list<self>
     */
    public static function pending(): array
    {
        return [self::Planned, self::InProgress, self::Testing];
    }
}
