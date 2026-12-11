<?php

namespace App\Filament\Widgets;

use App\Enums\LeadStatus;
use App\Models\DemoRequest;
use Filament\Widgets\ChartWidget;

class DemoRequestsChart extends ChartWidget
{
    protected static bool $isLazy = false;

    protected static ?int $sort = 2;

    protected ?string $heading = 'Demandes de démo';

    protected ?string $description = 'Reçues et gagnées sur les 12 derniers mois';

    protected ?string $maxHeight = '280px';

    public static function canView(): bool
    {
        return auth()->user()?->canManageSales() ?? false;
    }

    protected function getType(): string
    {
        return 'line';
    }

    protected function getData(): array
    {
        $requests = DemoRequest::query()
            ->where('created_at', '>=', now()->subMonths(11)->startOfMonth())
            ->get(['created_at', 'status']);

        $months = collect(range(11, 0))->map(fn (int $i) => now()->startOfMonth()->subMonthsNoOverflow($i));

        return [
            'datasets' => [
                [
                    'label' => 'Reçues',
                    'data' => $months->map(fn ($month) => $requests->filter(fn ($r) => $r->created_at->isSameMonth($month))->count())->all(),
                    'borderColor' => '#2A9D6F',
                    'backgroundColor' => 'rgba(42, 157, 111, 0.12)',
                    'fill' => true,
                    'tension' => 0.35,
                ],
                [
                    'label' => 'Gagnées',
                    'data' => $months->map(fn ($month) => $requests->filter(fn ($r) => $r->created_at->isSameMonth($month) && $r->status === LeadStatus::Won)->count())->all(),
                    'borderColor' => '#3B5BDB',
                    'backgroundColor' => 'transparent',
                    'borderDash' => [5, 4],
                    'tension' => 0.35,
                ],
            ],
            'labels' => $months->map(fn ($month) => ucfirst($month->translatedFormat('M y')))->all(),
        ];
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => ['legend' => ['display' => true, 'position' => 'bottom']],
            'scales' => ['y' => ['beginAtZero' => true, 'ticks' => ['precision' => 0]]],
        ];
    }
}
