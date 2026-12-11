<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\DemoRequests\DemoRequestResource;
use App\Models\DemoRequest;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class LatestDemoRequests extends TableWidget
{
    protected static bool $isLazy = false;

    protected static ?int $sort = 5;

    protected int|string|array $columnSpan = 1;

    protected static ?string $heading = 'Dernières demandes de démo';

    public static function canView(): bool
    {
        return auth()->user()?->canManageSales() ?? false;
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(DemoRequest::query()->with('product')->latest()->limit(6))
            ->paginated(false)
            ->recordUrl(fn (DemoRequest $record) => DemoRequestResource::getUrl('view', ['record' => $record]))
            ->emptyStateHeading('Aucune demande pour le moment')
            ->headerActions([
                \Filament\Actions\Action::make('all')->label('Tout voir')->link()->url(DemoRequestResource::getUrl('index')),
            ])
            ->columns([
                TextColumn::make('company')->label('Organisation')->weight('bold')->description(fn (DemoRequest $record) => $record->full_name),
                TextColumn::make('product.name')->label('Logiciel')->badge()->color('gray')->placeholder('—'),
                TextColumn::make('status')->label('Statut')->badge(),
                TextColumn::make('created_at')->label('Reçue')->since(),
            ]);
    }
}
