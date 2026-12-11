<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum PostCategory: string implements HasColor, HasLabel
{
    case News = 'news';
    case Product = 'product';
    case Guide = 'guide';
    case Event = 'event';

    public function getLabel(): string
    {
        return match ($this) {
            self::News => 'Actualité',
            self::Product => 'Produit',
            self::Guide => 'Guide',
            self::Event => 'Événement',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::News => 'gray',
            self::Product => 'primary',
            self::Guide => 'info',
            self::Event => 'warning',
        };
    }
}
