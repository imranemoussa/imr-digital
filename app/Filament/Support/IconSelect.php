<?php

namespace App\Filament\Support;

use App\Support\IconLibrary;
use Filament\Forms\Components\Select;

/**
 * Sélecteur d'icône avec aperçu, alimenté par la bibliothèque d'icônes du site.
 */
class IconSelect
{
    public static function make(string $name = 'icon', string $label = 'Icône'): Select
    {
        return Select::make($name)
            ->label($label)
            ->options(self::options())
            ->searchable()
            ->allowHtml()
            ->native(false);
    }

    /**
     * @return array<string, string>
     */
    protected static function options(): array
    {
        return collect(IconLibrary::options())
            ->mapWithKeys(fn (string $icon) => [$icon => '<span style="display:inline-flex;align-items:center;gap:10px">'
                .str_replace('<svg ', '<svg style="width:18px;height:18px" ', IconLibrary::svg($icon))
                .e($icon).'</span>'])
            ->all();
    }
}
