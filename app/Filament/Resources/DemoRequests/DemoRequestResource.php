<?php

namespace App\Filament\Resources\DemoRequests;

use App\Enums\LeadStatus;
use App\Filament\Concerns\ForSalesTeam;
use App\Filament\Resources\DemoRequests\Pages\ListDemoRequests;
use App\Filament\Resources\DemoRequests\Pages\ViewDemoRequest;
use App\Models\DemoRequest;
use App\Models\User;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use UnitEnum;

/**
 * Demandes de démonstration : pipeline commercial des landing pages.
 */
class DemoRequestResource extends Resource
{
    use ForSalesTeam;

    protected static ?string $model = DemoRequest::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPresentationChartLine;

    protected static string|UnitEnum|null $navigationGroup = 'Commercial';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Demandes de démo';

    protected static ?string $modelLabel = 'demande de démo';

    protected static ?string $pluralModelLabel = 'demandes de démo';

    protected static ?string $recordTitleAttribute = 'company';

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getGloballySearchableAttributes(): array
    {
        return ['company', 'full_name', 'email'];
    }

    public static function getNavigationBadge(): ?string
    {
        $count = DemoRequest::query()->where('status', LeadStatus::New)->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    /**
     * @return array<int, mixed>
     */
    public static function followUpFields(): array
    {
        return [
            Select::make('status')->label('Statut')->options(LeadStatus::class)->required()->native(false),
            Select::make('assigned_to')->label('Commercial en charge')->options(fn () => User::query()->where('is_active', true)->pluck('name', 'id'))->native(false),
            DateTimePicker::make('scheduled_at')->label('Date de la démo')->native(false)->seconds(false),
            Textarea::make('internal_notes')->label('Notes internes')->rows(4),
        ];
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema->columns(3)->components([
            Section::make('Demande')
                ->columnSpan(2)
                ->columns(2)
                ->schema([
                    TextEntry::make('product.name')->label('Logiciel')->badge()->placeholder('Non précisé'),
                    TextEntry::make('created_at')->label('Reçue le')->dateTime('d/m/Y à H:i'),
                    TextEntry::make('message')->label('Besoin exprimé')->placeholder('—')->columnSpanFull()->prose(),
                    TextEntry::make('internal_notes')->label('Notes internes')->placeholder('Aucune note')->columnSpanFull(),
                ]),
            Section::make('Contact')
                ->columnSpan(1)
                ->schema([
                    TextEntry::make('full_name')->label('Nom')->weight('bold'),
                    TextEntry::make('job_title')->label('Fonction')->placeholder('—'),
                    TextEntry::make('company')->label('Organisation'),
                    TextEntry::make('company_size')->label('Taille')->formatStateUsing(fn (?string $state) => DemoRequest::companySizes()[$state] ?? $state)->placeholder('—'),
                    TextEntry::make('email')->label('E-mail')->copyable()->url(fn (DemoRequest $record) => "mailto:{$record->email}"),
                    TextEntry::make('phone')->label('Téléphone')->copyable()->placeholder('—'),
                ]),
            Section::make('Suivi')
                ->columnSpanFull()
                ->columns(4)
                ->schema([
                    TextEntry::make('status')->label('Statut')->badge(),
                    TextEntry::make('assignee.name')->label('Commercial')->placeholder('Non attribuée'),
                    TextEntry::make('scheduled_at')->label('Démo prévue')->dateTime('d/m/Y à H:i')->placeholder('—'),
                    TextEntry::make('updated_at')->label('Dernière mise à jour')->since(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with(['product', 'assignee']))
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('company')->label('Organisation')->searchable(['company', 'full_name', 'email'])->weight('bold')
                    ->description(fn (DemoRequest $record) => $record->full_name.($record->job_title ? ' · '.$record->job_title : '')),
                TextColumn::make('product.name')->label('Logiciel')->badge()->color('gray')->placeholder('—'),
                TextColumn::make('status')->label('Statut')->badge()->sortable(),
                TextColumn::make('assignee.name')->label('Commercial')->placeholder('—')->toggleable(),
                TextColumn::make('scheduled_at')->label('Démo')->dateTime('d/m H:i')->placeholder('—')->sortable()->toggleable(),
                TextColumn::make('created_at')->label('Reçue')->since()->sortable()->tooltip(fn (DemoRequest $record) => $record->created_at->format('d/m/Y H:i')),
            ])
            ->filters([
                SelectFilter::make('status')->label('Statut')->options(LeadStatus::class)->multiple(),
                SelectFilter::make('product_id')->label('Logiciel')->relationship('product', 'name'),
                SelectFilter::make('assigned_to')->label('Commercial')->relationship('assignee', 'name'),
                Filter::make('mine')->label('Mes demandes')->query(fn (Builder $query) => $query->where('assigned_to', auth()->id()))->toggle(),
            ])
            ->recordActions([
                ViewAction::make(),
                Action::make('follow')
                    ->label('Suivi')
                    ->icon(Heroicon::OutlinedPencilSquare)
                    ->fillForm(fn (DemoRequest $record) => $record->only(['status', 'assigned_to', 'scheduled_at', 'internal_notes']))
                    ->schema(self::followUpFields())
                    ->action(fn (DemoRequest $record, array $data) => $record->update($data)),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('assignToMe')->label('M\'attribuer')->icon(Heroicon::OutlinedUserPlus)
                        ->action(fn (Collection $records) => $records->each->update(['assigned_to' => auth()->id()]))->deselectRecordsAfterCompletion(),
                    BulkAction::make('markContacted')->label('Marquer « contactée »')->icon(Heroicon::OutlinedPhone)
                        ->action(fn (Collection $records) => $records->each->update(['status' => LeadStatus::Contacted]))->deselectRecordsAfterCompletion(),
                    DeleteBulkAction::make(),
                ]),
            ])
            ->emptyStateHeading('Aucune demande de démo')
            ->emptyStateIcon(Heroicon::OutlinedPresentationChartLine);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListDemoRequests::route('/'),
            'view' => ViewDemoRequest::route('/{record}'),
        ];
    }
}
