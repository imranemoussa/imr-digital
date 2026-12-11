<?php

namespace App\Filament\Resources\ProductReleases\Pages;

use App\Enums\ReleaseStatus;
use App\Filament\Resources\ProductReleases\ProductReleaseResource;
use App\Models\ProductRelease;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListProductReleases extends ListRecords
{
    protected static string $resource = ProductReleaseResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()->label('Planifier une version')];
    }

    public function getTabs(): array
    {
        return [
            'pending' => Tab::make('À venir')
                ->badge(ProductRelease::query()->pending()->count())
                ->badgeColor('warning')
                ->modifyQueryUsing(fn (Builder $query) => $query->pending()),
            'overdue' => Tab::make('En retard')
                ->badge(ProductRelease::query()->pending()->whereDate('planned_for', '<', today())->count() ?: null)
                ->badgeColor('danger')
                ->modifyQueryUsing(fn (Builder $query) => $query->pending()->whereDate('planned_for', '<', today())),
            'released' => Tab::make('Déployées')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', ReleaseStatus::Released)),
            'all' => Tab::make('Toutes'),
        ];
    }
}
