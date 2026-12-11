<?php

namespace App\Filament\Widgets;

use App\Models\Product;
use Filament\Widgets\ChartWidget;

class LeadsByProductChart extends ChartWidget
{
    protected static bool $isLazy = false;

    protected static ?int $sort = 3;

    protected ?string $heading = 'Intérêt par logiciel';

    protected ?string $description = 'Répartition des demandes de démo';

    protected ?string $maxHeight = '280px';

    public static function canView(): bool
    {
        return auth()->user()?->canManageSales() ?? false;
    }

    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getData(): array
    {
        $products = Product::query()->ordered()->withCount('demoRequests')->get();

        return [
            'datasets' => [[
                'data' => $products->pluck('demo_requests_count')->all(),
                'backgroundColor' => $products->pluck('color')->all(),
                'borderWidth' => 0,
            ]],
            'labels' => $products->pluck('name')->all(),
        ];
    }

    protected function getOptions(): array
    {
        return [
            'cutout' => '68%',
            'plugins' => ['legend' => ['display' => true, 'position' => 'right']],
            'scales' => ['x' => ['display' => false], 'y' => ['display' => false]],
        ];
    }
}
