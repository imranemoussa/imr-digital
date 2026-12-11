<?php

namespace App\Filament\Resources\Products\RelationManagers;

use App\Filament\Resources\ProductReleases\Schemas\ReleaseForm;
use App\Filament\Resources\ProductReleases\Tables\ReleasesTable;
use Filament\Actions\CreateAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

class ReleasesRelationManager extends RelationManager
{
    protected static string $relationship = 'releases';

    protected static ?string $title = 'Versions & mises à jour';

    protected static ?string $modelLabel = 'version';

    public function form(Schema $schema): Schema
    {
        return ReleaseForm::configure($schema, withProduct: false);
    }

    public function table(Table $table): Table
    {
        return ReleasesTable::configure($table, withProduct: false)
            ->headerActions([CreateAction::make()->label('Planifier une version')]);
    }
}
