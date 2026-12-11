<?php

namespace App\Filament\Resources\ProductReleases;

use App\Filament\Concerns\ForContentManagers;
use App\Filament\Resources\ProductReleases\Pages\CreateProductRelease;
use App\Filament\Resources\ProductReleases\Pages\EditProductRelease;
use App\Filament\Resources\ProductReleases\Pages\ListProductReleases;
use App\Filament\Resources\ProductReleases\Schemas\ReleaseForm;
use App\Filament\Resources\ProductReleases\Tables\ReleasesTable;
use App\Models\ProductRelease;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

/**
 * Feuille de route et journal des versions de tous les logiciels.
 */
class ProductReleaseResource extends Resource
{
    use ForContentManagers;

    protected static ?string $model = ProductRelease::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRocketLaunch;

    protected static string|UnitEnum|null $navigationGroup = 'Catalogue';

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationLabel = 'Versions & mises à jour';

    protected static ?string $modelLabel = 'version';

    protected static ?string $pluralModelLabel = 'versions & mises à jour';

    protected static ?string $recordTitleAttribute = 'title';

    public static function getNavigationBadge(): ?string
    {
        $count = ProductRelease::query()->pending()->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        $overdue = ProductRelease::query()->pending()->whereDate('planned_for', '<', today())->exists();

        return $overdue ? 'danger' : 'warning';
    }

    public static function getNavigationBadgeTooltip(): ?string
    {
        return 'Mises à jour à venir';
    }

    public static function form(Schema $schema): Schema
    {
        return ReleaseForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ReleasesTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListProductReleases::route('/'),
            'create' => CreateProductRelease::route('/create'),
            'edit' => EditProductRelease::route('/{record}/edit'),
        ];
    }
}
