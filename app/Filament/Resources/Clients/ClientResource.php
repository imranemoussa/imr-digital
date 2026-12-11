<?php

namespace App\Filament\Resources\Clients;

use App\Filament\Concerns\ForContentManagers;
use App\Filament\Resources\Clients\Pages\ManageClients;
use App\Models\Client;
use BackedEnum;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Collection;
use UnitEnum;

/**
 * Entreprises clientes : logos du bandeau défilant « Ils nous font confiance ».
 */
class ClientResource extends Resource
{
    use ForContentManagers;

    protected static ?string $model = Client::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingOffice2;

    protected static string|UnitEnum|null $navigationGroup = 'Vitrine';

    protected static ?int $navigationSort = 1;

    protected static ?string $modelLabel = 'client';

    protected static ?string $pluralModelLabel = 'clients (logos)';

    protected static ?string $navigationLabel = 'Clients & logos';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            TextInput::make('name')->label('Nom de l\'entreprise')->required()->maxLength(120),
            TextInput::make('sector')->label('Secteur d\'activité')->maxLength(80),
            TextInput::make('website')->label('Site web')->url()->prefixIcon(Heroicon::OutlinedGlobeAlt),
            Select::make('products')->label('Logiciels utilisés')->relationship('products', 'name')->multiple()->preload(),
            FileUpload::make('logo')
                ->label('Logo')
                ->helperText('PNG ou SVG à fond transparent, de préférence horizontal. Sans logo, le nom est affiché en texte.')
                ->image()
                ->acceptedFileTypes(['image/png', 'image/svg+xml', 'image/webp', 'image/jpeg'])
                ->disk('public')->directory('clients')->visibility('public')
                ->maxSize(1024)
                ->columnSpanFull(),
            Toggle::make('is_active')->label('Afficher dans le bandeau défilant')->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort')
            ->reorderable('sort')
            ->columns([
                ImageColumn::make('logo')->label('Logo')->disk('public')->imageHeight(36)->placeholder('Texte'),
                TextColumn::make('name')->label('Entreprise')->searchable()->weight('bold')->description(fn (Client $record) => $record->sector),
                TextColumn::make('products.name')->label('Logiciels')->badge()->separator(','),
                TextColumn::make('website')->label('Site')->url(fn (Client $record) => $record->website, true)->limit(30)->toggleable(isToggledHiddenByDefault: true),
                ToggleColumn::make('is_active')->label('Visible'),
            ])
            ->filters([
                SelectFilter::make('products')->label('Logiciel')->relationship('products', 'name'),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('hide')->label('Masquer du bandeau')->icon(Heroicon::OutlinedEyeSlash)
                        ->action(fn (Collection $records) => $records->each->update(['is_active' => false]))->deselectRecordsAfterCompletion(),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageClients::route('/')];
    }
}
