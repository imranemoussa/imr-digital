<?php

namespace App\Filament\Resources\Testimonials;

use App\Filament\Concerns\ForContentManagers;
use App\Filament\Resources\Testimonials\Pages\ManageTestimonials;
use App\Models\Testimonial;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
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
use UnitEnum;

class TestimonialResource extends Resource
{
    use ForContentManagers;

    protected static ?string $model = Testimonial::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChatBubbleLeftRight;

    protected static string|UnitEnum|null $navigationGroup = 'Vitrine';

    protected static ?int $navigationSort = 2;

    protected static ?string $modelLabel = 'témoignage';

    protected static ?string $pluralModelLabel = 'témoignages';

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            TextInput::make('author_name')->label('Nom')->required(),
            TextInput::make('author_role')->label('Fonction'),
            TextInput::make('company')->label('Entreprise'),
            Select::make('product_id')->label('Logiciel concerné')->relationship('product', 'name')->preload()->placeholder('Général'),
            Textarea::make('quote')->label('Témoignage')->required()->rows(4)->maxLength(600)->columnSpanFull(),
            Select::make('rating')->label('Note')->options([5 => '★★★★★', 4 => '★★★★', 3 => '★★★'])->default(5)->required(),
            FileUpload::make('photo')->label('Photo')->image()->avatar()->disk('public')->directory('testimonials')->visibility('public')->maxSize(1024),
            Toggle::make('is_published')->label('Publié')->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort')
            ->reorderable('sort')
            ->columns([
                ImageColumn::make('photo')->label('')->disk('public')->circular(),
                TextColumn::make('author_name')->label('Auteur')->searchable()->weight('bold')->description(fn (Testimonial $record) => collect([$record->author_role, $record->company])->filter()->implode(' · ')),
                TextColumn::make('quote')->label('Citation')->limit(80)->wrap(),
                TextColumn::make('product.name')->label('Logiciel')->badge()->placeholder('Général'),
                ToggleColumn::make('is_published')->label('Publié'),
            ])
            ->filters([SelectFilter::make('product_id')->label('Logiciel')->relationship('product', 'name')])
            ->recordActions([EditAction::make(), DeleteAction::make()])
            ->toolbarActions([DeleteBulkAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageTestimonials::route('/')];
    }
}
