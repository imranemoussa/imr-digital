<?php

namespace App\Filament\Resources\ProductReleases\Tables;

use App\Enums\ReleaseStatus;
use App\Enums\ReleaseType;
use App\Models\ProductRelease;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Grouping\Group;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ReleasesTable
{
    public static function configure(Table $table, bool $withProduct = true): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with('product'))
            ->defaultSort(fn (Builder $query) => $query
                ->orderByRaw("case when status = 'released' then 1 else 0 end")
                ->orderByRaw('coalesce(released_at, planned_for) desc'))
            ->groups($withProduct ? [Group::make('product.name')->label('Logiciel')->collapsible()] : [])
            ->columns(array_values(array_filter([
                $withProduct ? TextColumn::make('product.name')
                    ->label('Logiciel')
                    ->badge()
                    ->color(fn (ProductRelease $record) => \Filament\Support\Colors\Color::hex($record->product->color))
                    ->sortable() : null,
                TextColumn::make('version')
                    ->label('Version')
                    ->prefix('v')
                    ->fontFamily('mono')
                    ->weight('bold')
                    ->searchable(),
                TextColumn::make('title')->label('Titre')->limit(50)->searchable()->wrap(),
                TextColumn::make('type')->label('Type')->badge(),
                TextColumn::make('status')->label('Statut')->badge(),
                TextColumn::make('planned_for')
                    ->label('Prévue le')
                    ->date('d/m/Y')
                    ->sortable()
                    ->color(fn (ProductRelease $record) => $record->isOverdue() ? 'danger' : null)
                    ->description(fn (ProductRelease $record) => $record->isOverdue() ? 'En retard' : null)
                    ->placeholder('—'),
                TextColumn::make('released_at')->label('Déployée le')->date('d/m/Y')->sortable()->placeholder('—'),
                IconColumn::make('is_public')->label('Publique')->boolean()->alignCenter()->toggleable(),
            ])))
            ->filters(array_values(array_filter([
                $withProduct ? SelectFilter::make('product_id')->label('Logiciel')->relationship('product', 'name') : null,
                SelectFilter::make('status')->label('Statut')->options(ReleaseStatus::class)->multiple(),
                SelectFilter::make('type')->label('Type')->options(ReleaseType::class),
                TernaryFilter::make('pending')
                    ->label('À faire')
                    ->placeholder('Toutes')
                    ->trueLabel('Mises à jour à venir')
                    ->falseLabel('Déployées')
                    ->queries(
                        true: fn (Builder $query) => $query->pending(),
                        false: fn (Builder $query) => $query->where('status', ReleaseStatus::Released),
                    ),
            ])))
            ->recordActions([
                Action::make('advance')
                    ->label(fn (ProductRelease $record) => match ($record->status) {
                        ReleaseStatus::Planned => 'Démarrer',
                        ReleaseStatus::InProgress => 'Passer en recette',
                        default => 'Déployer',
                    })
                    ->icon(fn (ProductRelease $record) => $record->status === ReleaseStatus::Testing ? Heroicon::OutlinedRocketLaunch : Heroicon::OutlinedArrowRightCircle)
                    ->color(fn (ProductRelease $record) => $record->status === ReleaseStatus::Testing ? 'success' : 'gray')
                    ->visible(fn (ProductRelease $record) => $record->status !== ReleaseStatus::Released)
                    ->requiresConfirmation(fn (ProductRelease $record) => $record->status === ReleaseStatus::Testing)
                    ->modalHeading(fn (ProductRelease $record) => "Déployer {$record->product->name} v{$record->version} ?")
                    ->modalDescription('La version sera marquée comme déployée aujourd\'hui et apparaîtra dans les nouveautés du site si elle est publique.')
                    ->action(function (ProductRelease $record) {
                        $record->update(['status' => match ($record->status) {
                            ReleaseStatus::Planned => ReleaseStatus::InProgress,
                            ReleaseStatus::InProgress => ReleaseStatus::Testing,
                            default => ReleaseStatus::Released,
                        }]);
                    }),
                ActionGroup::make([
                    EditAction::make(),
                    DeleteAction::make(),
                ]),
            ])
            ->toolbarActions([
                BulkActionGroup::make([DeleteBulkAction::make()]),
            ])
            ->emptyStateHeading('Aucune version')
            ->emptyStateDescription('Planifiez la prochaine mise à jour pour suivre son avancement.');
    }
}
