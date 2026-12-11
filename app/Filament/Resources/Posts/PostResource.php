<?php

namespace App\Filament\Resources\Posts;

use App\Enums\PostCategory;
use App\Filament\Concerns\ForContentManagers;
use App\Filament\Resources\Posts\Pages\CreatePost;
use App\Filament\Resources\Posts\Pages\EditPost;
use App\Filament\Resources\Posts\Pages\ListPosts;
use App\Models\Post;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use UnitEnum;

class PostResource extends Resource
{
    use ForContentManagers;

    protected static ?string $model = Post::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedNewspaper;

    protected static string|UnitEnum|null $navigationGroup = 'Vitrine';

    protected static ?int $navigationSort = 3;

    protected static ?string $modelLabel = 'article';

    protected static ?string $pluralModelLabel = 'articles';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(3)->components([
            Group::make([
                Section::make()->schema([
                    TextInput::make('title')->label('Titre')->required()->maxLength(190)
                        ->live(onBlur: true)
                        ->afterStateUpdated(fn (string $operation, ?string $state, Set $set) => $operation === 'create' ? $set('slug', Str::slug((string) $state)) : null),
                    TextInput::make('slug')->label('Adresse (slug)')->prefix('/blog/')->required()->alphaDash()->unique(ignoreRecord: true),
                    Textarea::make('excerpt')->label('Chapô')->rows(3)->maxLength(500),
                    RichEditor::make('body')->label('Contenu')
                        ->toolbarButtons(['bold', 'italic', 'underline', 'link', 'h2', 'h3', 'bulletList', 'orderedList', 'blockquote', 'attachFiles', 'undo', 'redo'])
                        ->fileAttachmentsDisk('public')->fileAttachmentsDirectory('posts/content')->fileAttachmentsVisibility('public'),
                ]),
            ])->columnSpan(['lg' => 2]),
            Group::make([
                Section::make('Publication')->schema([
                    DateTimePicker::make('published_at')->label('Date de publication')->helperText('Vide = brouillon. Date future = publication programmée.')->native(false)->seconds(false),
                    Select::make('category')->label('Catégorie')->options(PostCategory::class)->default(PostCategory::News->value)->required()->native(false),
                    Select::make('product_id')->label('Logiciel lié')->relationship('product', 'name')->preload(),
                    Select::make('author_id')->label('Auteur')->relationship('author', 'name')->default(fn () => auth()->id())->preload(),
                    Toggle::make('is_featured')->label('À la une'),
                ]),
                Section::make('Image de couverture')->schema([
                    FileUpload::make('cover_image')->hiddenLabel()->image()->disk('public')->directory('posts')->visibility('public')->imageEditor()->imageAspectRatio('16:9')->automaticallyCropImagesToAspectRatio()->maxSize(4096),
                ]),
            ])->columnSpan(['lg' => 1]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (\Illuminate\Database\Eloquent\Builder $query) => $query->with('product'))
            ->defaultSort('published_at', 'desc')
            ->columns([
                ImageColumn::make('cover_image')->label('')->disk('public')->imageHeight(40),
                TextColumn::make('title')->label('Titre')->searchable()->limit(70)->weight('bold')->description(fn (Post $record) => $record->product?->name),
                TextColumn::make('category')->label('Catégorie')->badge(),
                TextColumn::make('published_at')->label('Publication')->dateTime('d/m/Y H:i')->sortable()->placeholder('Brouillon')->badge()
                    ->color(fn (Post $record) => match (true) {
                        $record->published_at === null => 'gray',
                        $record->published_at->isFuture() => 'warning',
                        default => 'success',
                    }),
            ])
            ->filters([
                SelectFilter::make('category')->label('Catégorie')->options(PostCategory::class),
                SelectFilter::make('product_id')->label('Logiciel')->relationship('product', 'name'),
            ])
            ->recordActions([
                Action::make('view')->label('Voir')->icon(Heroicon::OutlinedArrowTopRightOnSquare)->color('gray')
                    ->url(fn (Post $record) => $record->url(), true)
                    ->visible(fn (Post $record) => $record->published_at?->isPast() ?? false),
                EditAction::make(),
            ])
            ->toolbarActions([DeleteBulkAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPosts::route('/'),
            'create' => CreatePost::route('/create'),
            'edit' => EditPost::route('/{record}/edit'),
        ];
    }
}
