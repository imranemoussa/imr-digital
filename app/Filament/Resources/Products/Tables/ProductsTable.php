<?php

namespace App\Filament\Resources\Products\Tables;

use App\Models\Product;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ColorColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with('latestRelease')->withCount([
                'demoRequests',
                'releases as pending_releases_count' => fn (Builder $query) => $query->pending(),
            ]))
            ->defaultSort('sort')
            ->reorderable('sort')
            ->columns([
                ColorColumn::make('color')->label(''),
                TextColumn::make('name')
                    ->label('Logiciel')
                    ->weight('bold')
                    ->searchable()
                    ->description(fn (Product $record) => $record->category),
                TextColumn::make('latestRelease.version')
                    ->label('Version en ligne')
                    ->badge()
                    ->color('success')
                    ->prefix('v')
                    ->placeholder('—'),
                TextColumn::make('pending_releases_count')
                    ->label('Mises à jour à venir')
                    ->badge()
                    ->color(fn (int $state) => $state > 0 ? 'warning' : 'gray')
                    ->alignCenter(),
                TextColumn::make('demo_requests_count')->label('Demandes de démo')->alignCenter()->sortable(),
                ToggleColumn::make('is_published')->label('Publié'),
                TextColumn::make('updated_at')->label('Modifié')->since()->sortable()->toggleable(),
            ])
            ->recordActions([
                Action::make('view')
                    ->label('Voir la page')
                    ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                    ->color('gray')
                    ->url(fn (Product $record) => $record->url(), shouldOpenInNewTab: true),
                EditAction::make(),
            ]);
    }
}
