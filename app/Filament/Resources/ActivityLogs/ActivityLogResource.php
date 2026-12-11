<?php

namespace App\Filament\Resources\ActivityLogs;

use App\Filament\Concerns\ForAdmins;
use App\Filament\Resources\ActivityLogs\Pages\ListActivityLogs;
use App\Models\ActivityLog;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

/**
 * Journal d'audit : qui a fait quoi, et quand, dans l'administration.
 */
class ActivityLogResource extends Resource
{
    use ForAdmins;

    protected static ?string $model = ActivityLog::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;

    protected static string|UnitEnum|null $navigationGroup = 'Système';

    protected static ?int $navigationSort = 4;

    protected static ?string $navigationLabel = 'Journal d\'activité';

    protected static ?string $modelLabel = 'événement';

    protected static ?string $pluralModelLabel = 'journal d\'activité';

    public static function canCreate(): bool
    {
        return false;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with('user'))
            ->defaultSort('created_at', 'desc')
            ->poll('30s')
            ->columns([
                TextColumn::make('created_at')->label('Date')->dateTime('d/m/Y H:i:s')->sortable()->description(fn (ActivityLog $record) => $record->created_at->diffForHumans()),
                TextColumn::make('user.name')->label('Utilisateur')->placeholder('Système')->searchable(),
                TextColumn::make('event')->label('Action')->badge()
                    ->formatStateUsing(fn (string $state) => ActivityLog::eventLabel($state))
                    ->color(fn (string $state) => ActivityLog::eventColor($state)),
                TextColumn::make('subject_type')->label('Élément')
                    ->formatStateUsing(fn (?string $state) => $state ? self::typeLabel($state) : '—')
                    ->placeholder('—'),
                TextColumn::make('description')->label('Détail')->searchable()->wrap()
                    ->description(fn (ActivityLog $record) => isset($record->properties['fields']) ? 'Champs : '.implode(', ', $record->properties['fields']) : null),
                TextColumn::make('ip_address')->label('IP')->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('event')->label('Action')->options(collect(['created', 'updated', 'deleted', 'login', 'system', 'settings'])->mapWithKeys(fn ($e) => [$e => ActivityLog::eventLabel($e)])),
                SelectFilter::make('user_id')->label('Utilisateur')->relationship('user', 'name'),
                Filter::make('period')
                    ->schema([
                        DatePicker::make('from')->label('Du')->native(false),
                        DatePicker::make('until')->label('Au')->native(false),
                    ])
                    ->query(fn (Builder $query, array $data) => $query
                        ->when($data['from'] ?? null, fn (Builder $q, $date) => $q->whereDate('created_at', '>=', $date))
                        ->when($data['until'] ?? null, fn (Builder $q, $date) => $q->whereDate('created_at', '<=', $date))),
            ]);
    }

    protected static function typeLabel(string $type): string
    {
        return match (class_basename($type)) {
            'Product' => 'Logiciel',
            'ProductRelease' => 'Version',
            'Client' => 'Client',
            'Testimonial' => 'Témoignage',
            'Service' => 'Service',
            'Post' => 'Article',
            'DemoRequest' => 'Demande de démo',
            'User' => 'Utilisateur',
            default => class_basename($type),
        };
    }

    public static function getPages(): array
    {
        return ['index' => ListActivityLogs::route('/')];
    }
}
