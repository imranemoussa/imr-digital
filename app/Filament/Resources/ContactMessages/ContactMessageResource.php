<?php

namespace App\Filament\Resources\ContactMessages;

use App\Filament\Concerns\ForSalesTeam;
use App\Filament\Resources\ContactMessages\Pages\ListContactMessages;
use App\Filament\Resources\ContactMessages\Pages\ViewContactMessage;
use App\Models\ContactMessage;
use BackedEnum;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use UnitEnum;

class ContactMessageResource extends Resource
{
    use ForSalesTeam;

    protected static ?string $model = ContactMessage::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedEnvelope;

    protected static string|UnitEnum|null $navigationGroup = 'Commercial';

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationLabel = 'Messages';

    protected static ?string $modelLabel = 'message';

    protected static ?string $pluralModelLabel = 'messages de contact';

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getNavigationBadge(): ?string
    {
        $count = ContactMessage::query()->unread()->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema->columns(3)->components([
            Section::make(fn (ContactMessage $record) => $record->subject)
                ->columnSpan(2)
                ->schema([
                    TextEntry::make('message')->hiddenLabel()->prose()->formatStateUsing(fn (string $state) => nl2br(e($state)))->html(),
                ]),
            Section::make('Expéditeur')
                ->columnSpan(1)
                ->schema([
                    TextEntry::make('full_name')->label('Nom')->weight('bold'),
                    TextEntry::make('email')->label('E-mail')->copyable()->url(fn (ContactMessage $record) => "mailto:{$record->email}"),
                    TextEntry::make('phone')->label('Téléphone')->placeholder('—')->copyable(),
                    TextEntry::make('company')->label('Entreprise')->placeholder('—'),
                    TextEntry::make('created_at')->label('Reçu le')->dateTime('d/m/Y à H:i'),
                    TextEntry::make('replied_at')->label('Répondu le')->dateTime('d/m/Y à H:i')->placeholder('Pas encore'),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                IconColumn::make('read_at')->label('')
                    ->state(fn (ContactMessage $record) => $record->read_at === null)
                    ->boolean()
                    ->trueIcon(Heroicon::Envelope)->falseIcon(Heroicon::OutlinedEnvelopeOpen)
                    ->trueColor('warning')->falseColor('gray'),
                TextColumn::make('full_name')->label('Expéditeur')->searchable(['full_name', 'email', 'company'])
                    ->weight(fn (ContactMessage $record) => $record->read_at ? null : FontWeight::Bold)
                    ->description(fn (ContactMessage $record) => $record->company ?? $record->email),
                TextColumn::make('subject')->label('Objet')->searchable()->limit(60)
                    ->weight(fn (ContactMessage $record) => $record->read_at ? null : FontWeight::Bold),
                TextColumn::make('created_at')->label('Reçu')->since()->sortable(),
            ])
            ->filters([
                TernaryFilter::make('read_at')->label('Lecture')->placeholder('Tous')->trueLabel('Lus')->falseLabel('Non lus')
                    ->queries(
                        true: fn (Builder $query) => $query->whereNotNull('read_at'),
                        false: fn (Builder $query) => $query->whereNull('read_at'),
                    ),
            ])
            ->recordActions([ViewAction::make()])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('markAsRead')->label('Marquer comme lus')->icon(Heroicon::OutlinedEnvelopeOpen)
                        ->action(fn (Collection $records) => $records->each->markAsRead())->deselectRecordsAfterCompletion(),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListContactMessages::route('/'),
            'view' => ViewContactMessage::route('/{record}'),
        ];
    }
}
