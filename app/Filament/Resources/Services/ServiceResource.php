<?php

namespace App\Filament\Resources\Services;

use App\Filament\Concerns\ForContentManagers;
use App\Filament\Resources\Services\Pages\ManageServices;
use App\Filament\Support\IconSelect;
use App\Models\Service;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use UnitEnum;

class ServiceResource extends Resource
{
    use ForContentManagers;

    protected static ?string $model = Service::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedWrenchScrewdriver;

    protected static string|UnitEnum|null $navigationGroup = 'Catalogue';

    protected static ?int $navigationSort = 3;

    protected static ?string $modelLabel = 'service';

    protected static ?string $pluralModelLabel = 'services';

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            TextInput::make('title')->label('Titre')->required(),
            IconSelect::make()->required(),
            Textarea::make('summary')->label('Description')->required()->rows(3)->columnSpanFull(),
            Repeater::make('items')->label('Prestations')->schema([TextInput::make('label')->hiddenLabel()->required()])->grid(2)->reorderableWithButtons()->addActionLabel('Ajouter une prestation')->columnSpanFull(),
            Toggle::make('is_published')->label('Publié')->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort')
            ->reorderable('sort')
            ->columns([
                TextColumn::make('title')->label('Service')->weight('bold')->searchable()->description(fn (Service $record) => \Illuminate\Support\Str::limit($record->summary, 90)),
                TextColumn::make('items')->label('Prestations')->state(fn (Service $record) => count($record->items ?? []))->badge(),
                ToggleColumn::make('is_published')->label('Publié'),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageServices::route('/')];
    }
}
