<?php

namespace App\Filament\Support;

/**
 * Palettes OKLCH dérivées du logo IMR Digital (vert #2A9D6F, encre #0F1729).
 */
class BrandColors
{
    /**
     * @return array<int, string>
     */
    public static function green(): array
    {
        return self::palette(160, [
            50 => [0.97, 0.02], 100 => [0.94, 0.04], 200 => [0.88, 0.07], 300 => [0.8, 0.1], 400 => [0.68, 0.12],
            500 => [0.58, 0.12], 600 => [0.5, 0.11], 700 => [0.43, 0.09], 800 => [0.39, 0.07], 900 => [0.33, 0.06], 950 => [0.24, 0.04],
        ]);
    }

    /**
     * @return array<int, string>
     */
    public static function ink(): array
    {
        return self::palette(265, [
            50 => [0.985, 0.003], 100 => [0.965, 0.006], 200 => [0.925, 0.01], 300 => [0.87, 0.015], 400 => [0.71, 0.02],
            500 => [0.55, 0.025], 600 => [0.45, 0.03], 700 => [0.37, 0.035], 800 => [0.28, 0.035], 900 => [0.22, 0.035], 950 => [0.16, 0.03],
        ]);
    }

    /**
     * @param  array<int, array{float, float}>  $shades
     * @return array<int, string>
     */
    protected static function palette(int $hue, array $shades): array
    {
        return array_map(fn (array $shade) => "oklch({$shade[0]} {$shade[1]} {$hue})", $shades);
    }
}
