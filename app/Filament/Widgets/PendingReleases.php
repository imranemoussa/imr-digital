<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\ProductReleases\ProductReleaseResource;
use App\Models\ProductRelease;
use Filament\Support\Colors\Color;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class PendingReleases extends TableWidget
{
    protected static bool $isLazy = false;

    protected static ?int $sort = 4;

    protected int|string|array $columnSpan = 1;

    protected static ?string $heading = 'Mises à jour à faire';

    public static function canView(): bool
    {
        return auth()->user()?->canManageContent() ?? false;
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(ProductRelease::query()->pending()->with('product')->orderByRaw('planned_for is null')->orderBy('planned_for'))
            ->paginated(false)
            ->recordUrl(fn (ProductRelease $record) => ProductReleaseResource::getUrl('edit', ['record' => $record]))
            ->emptyStateHeading('Aucune mise à jour planifiée')
            ->emptyStateIcon('heroicon-o-check-badge')
            ->headerActions([
                \Filament\Actions\Action::make('all')->label('Feuille de route')->link()->url(ProductReleaseResource::getUrl('index')),
            ])
            ->columns([
                TextColumn::make('product.name')->label('Logiciel')->badge()->color(fn (ProductRelease $record) => Color::hex($record->product->color)),
                TextColumn::make('version')->label('Version')->prefix('v')->fontFamily('mono')->description(fn (ProductRelease $record) => \Illuminate\Support\Str::limit($record->title, 40)),
                TextColumn::make('status')->label('Statut')->badge()
                    ->formatStateUsing(fn (ProductRelease $record) => $record->isOverdue() ? 'En retard' : $record->status->getLabel())
                    ->color(fn (ProductRelease $record) => $record->isOverdue() ? 'danger' : $record->status->getColor()),
                TextColumn::make('planned_for')->label('Échéance')->date('d/m/Y')->placeholder('—')
                    ->color(fn (ProductRelease $record) => $record->isOverdue() ? 'danger' : null)
                    ->description(fn (ProductRelease $record) => $record->planned_for ? ($record->isOverdue() ? 'En retard de '.$record->planned_for->diffForHumans(null, true) : $record->planned_for->diffForHumans()) : null),
            ]);
    }
}
