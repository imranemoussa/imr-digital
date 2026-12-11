<?php

namespace App\Filament\Resources\Products\Schemas;

use App\Filament\Support\IconSelect;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Str;

/**
 * Formulaire d'un logiciel : chaque onglet correspond à une section de sa landing page.
 */
class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->columns(1)->components([
            Tabs::make('Logiciel')
                ->persistTabInQueryString()
                ->tabs([
                    self::general(),
                    self::hero(),
                    self::features(),
                    self::modules(),
                    self::pricing(),
                    self::media(),
                    self::seo(),
                ]),
        ]);
    }

    protected static function general(): Tab
    {
        return Tab::make('Général')
            ->icon(Heroicon::OutlinedIdentification)
            ->schema([
                Grid::make(3)->schema([
                    Section::make('Identité')
                        ->columnSpan(2)
                        ->columns(2)
                        ->schema([
                            TextInput::make('name')
                                ->label('Nom')
                                ->required()
                                ->maxLength(80)
                                ->live(onBlur: true)
                                ->afterStateUpdated(fn (string $operation, ?string $state, Set $set) => $operation === 'create' ? $set('slug', Str::slug((string) $state)) : null),
                            TextInput::make('slug')
                                ->label('Adresse (slug)')
                                ->prefix('/logiciels/')
                                ->required()
                                ->alphaDash()
                                ->unique(ignoreRecord: true),
                            TextInput::make('category')->label('Catégorie')->required()->placeholder('Gestion scolaire')->maxLength(80),
                            TextInput::make('tagline')->label('Accroche')->required()->maxLength(160)->columnSpanFull(),
                            Textarea::make('summary')->label('Résumé')->helperText('Affiché sur les cartes du site et dans le menu.')->required()->rows(3)->maxLength(600)->columnSpanFull(),
                        ]),
                    Section::make('Apparence & publication')
                        ->columnSpan(1)
                        ->schema([
                            ColorPicker::make('color')->label('Couleur du logiciel')->required()->helperText('Utilisée sur toute la landing page.'),
                            IconSelect::make()->required(),
                            FileUpload::make('logo')->label('Logo (optionnel)')->helperText('Remplace l\'icône. Format carré.')->image()->disk('public')->directory('products/logos')->visibility('public')->imageEditor()->maxSize(2048),
                            Toggle::make('is_published')->label('Publié sur le site')->default(true),
                            Toggle::make('is_featured')->label('Mis en avant sur l\'accueil')->default(true),
                            TextInput::make('sort')->label('Ordre d\'affichage')->numeric()->default(0),
                        ]),
                ]),
            ]);
    }

    protected static function hero(): Tab
    {
        return Tab::make('Landing page')
            ->icon(Heroicon::OutlinedSparkles)
            ->schema([
                Section::make('En-tête (hero)')
                    ->columns(2)
                    ->schema([
                        TextInput::make('hero_title')->label('Titre principal')->required()->maxLength(160)->columnSpanFull(),
                        Textarea::make('hero_subtitle')->label('Sous-titre')->rows(3)->maxLength(400)->columnSpanFull(),
                        FileUpload::make('hero_image')->label('Capture d\'écran du hero')->helperText('Sans image, une maquette d\'interface est générée automatiquement aux couleurs du logiciel.')->image()->disk('public')->directory('products/hero')->visibility('public')->imageEditor()->maxSize(4096)->columnSpanFull(),
                    ]),
                Section::make('Chiffres clés')
                    ->description('Bandeau de 4 indicateurs sous l\'en-tête.')
                    ->schema([
                        Repeater::make('stats')->hiddenLabel()->schema([
                            TextInput::make('value')->label('Valeur')->required()->placeholder('-80 %'),
                            TextInput::make('label')->label('Libellé')->required(),
                        ])->columns(2)->grid(2)->maxItems(4)->reorderableWithButtons()->addActionLabel('Ajouter un chiffre')->defaultItems(0),
                    ]),
                Section::make('Présentation')
                    ->schema([
                        RichEditor::make('description')->label('Texte de présentation')->toolbarButtons(['bold', 'italic', 'link', 'bulletList', 'orderedList', 'h3', 'undo', 'redo']),
                        Repeater::make('benefits')->label('Bénéfices (encadré)')->schema([
                            TextInput::make('title')->label('Titre')->required(),
                            TextInput::make('description')->label('Détail'),
                        ])->columns(2)->reorderableWithButtons()->collapsible()->itemLabel(fn (array $state) => $state['title'] ?? null)->addActionLabel('Ajouter un bénéfice')->defaultItems(0),
                        Repeater::make('audiences')->label('Conçu pour (publics cibles)')->schema([
                            TextInput::make('label')->label('Public')->required(),
                            IconSelect::make(),
                        ])->columns(2)->grid(2)->reorderableWithButtons()->addActionLabel('Ajouter un public')->defaultItems(0),
                    ]),
            ]);
    }

    protected static function features(): Tab
    {
        return Tab::make('Fonctionnalités')
            ->icon(Heroicon::OutlinedSquares2x2)
            ->badge(fn ($record) => $record ? count($record->features ?? []) : null)
            ->schema([
                Section::make('Fonctionnalités')
                    ->description('Grille de cartes : 6 fonctionnalités donnent le meilleur rendu.')
                    ->schema([
                        Repeater::make('features')->hiddenLabel()->schema([
                            IconSelect::make()->required(),
                            TextInput::make('title')->label('Titre')->required(),
                            Textarea::make('description')->label('Description')->rows(2)->columnSpanFull(),
                        ])->columns(2)->grid(2)->reorderableWithButtons()->collapsible()->cloneable()->itemLabel(fn (array $state) => $state['title'] ?? null)->addActionLabel('Ajouter une fonctionnalité')->defaultItems(0),
                    ]),
                Section::make('Comment ça marche')
                    ->schema([
                        Repeater::make('steps')->hiddenLabel()->schema([
                            TextInput::make('title')->label('Étape')->required(),
                            Textarea::make('description')->label('Description')->rows(2),
                        ])->grid(2)->reorderableWithButtons()->itemLabel(fn (array $state) => $state['title'] ?? null)->addActionLabel('Ajouter une étape')->defaultItems(0),
                    ]),
                Section::make('Intégrations')
                    ->schema([
                        Repeater::make('integrations')->hiddenLabel()->schema([TextInput::make('label')->hiddenLabel()->required()])->grid(3)->addActionLabel('Ajouter une intégration')->defaultItems(0),
                    ]),
            ]);
    }

    protected static function modules(): Tab
    {
        return Tab::make('Modules')
            ->icon(Heroicon::OutlinedRectangleStack)
            ->badge(fn ($record) => $record ? count($record->modules ?? []) : null)
            ->schema([
                Repeater::make('modules')->hiddenLabel()->schema([
                    TextInput::make('title')->label('Nom du module')->required(),
                    IconSelect::make(),
                    Textarea::make('description')->label('Description')->rows(2)->columnSpanFull(),
                    Textarea::make('items')->label('Points clés')->helperText('Un point par ligne.')->rows(4)->columnSpanFull(),
                ])->columns(2)->reorderableWithButtons()->collapsible()->collapsed()->itemLabel(fn (array $state) => $state['title'] ?? null)->addActionLabel('Ajouter un module')->defaultItems(0),
            ]);
    }

    protected static function pricing(): Tab
    {
        return Tab::make('Tarifs & FAQ')
            ->icon(Heroicon::OutlinedBanknotes)
            ->schema([
                Section::make('Offres tarifaires')
                    ->description('Laisser vide pour masquer la section Tarifs.')
                    ->schema([
                        Repeater::make('plans')->hiddenLabel()->schema([
                            TextInput::make('name')->label('Nom de l\'offre')->required(),
                            TextInput::make('price')->label('Prix')->placeholder('Sur devis'),
                            TextInput::make('period')->label('Période / précision')->placeholder('par mois'),
                            TextInput::make('cta')->label('Texte du bouton')->placeholder('Demander un devis'),
                            Textarea::make('description')->label('Description')->rows(2)->columnSpanFull(),
                            Textarea::make('features')->label('Inclus')->helperText('Un élément par ligne.')->rows(5)->columnSpanFull(),
                            Toggle::make('highlighted')->label('Offre mise en avant'),
                        ])->columns(2)->grid(3)->maxItems(4)->reorderableWithButtons()->collapsible()->itemLabel(fn (array $state) => $state['name'] ?? null)->addActionLabel('Ajouter une offre')->defaultItems(0),
                    ]),
                Section::make('Questions fréquentes')
                    ->schema([
                        Repeater::make('faqs')->hiddenLabel()->schema([
                            TextInput::make('question')->label('Question')->required(),
                            Textarea::make('answer')->label('Réponse')->required()->rows(3),
                        ])->reorderableWithButtons()->collapsible()->itemLabel(fn (array $state) => $state['question'] ?? null)->addActionLabel('Ajouter une question')->defaultItems(0),
                    ]),
            ]);
    }

    protected static function media(): Tab
    {
        return Tab::make('Médias & liens')
            ->icon(Heroicon::OutlinedPhoto)
            ->schema([
                Section::make('Captures d\'écran')
                    ->schema([
                        FileUpload::make('screenshots')->hiddenLabel()->image()->multiple()->reorderable()->panelLayout('grid')->disk('public')->directory('products/screenshots')->visibility('public')->maxFiles(9)->maxSize(4096),
                    ]),
                Section::make('Liens')
                    ->columns(3)
                    ->schema([
                        TextInput::make('app_url')->label('URL de l\'application')->url()->prefixIcon(Heroicon::OutlinedGlobeAlt),
                        TextInput::make('docs_url')->label('URL de la documentation')->url()->prefixIcon(Heroicon::OutlinedBookOpen),
                        FileUpload::make('brochure')->label('Brochure PDF')->acceptedFileTypes(['application/pdf'])->disk('public')->directory('products/brochures')->visibility('public')->maxSize(10240),
                    ]),
            ]);
    }

    protected static function seo(): Tab
    {
        return Tab::make('SEO')
            ->icon(Heroicon::OutlinedMagnifyingGlass)
            ->schema([
                Section::make('Référencement')
                    ->description('Optionnel : par défaut, le nom, l\'accroche et le résumé sont utilisés.')
                    ->schema([
                        TextInput::make('seo_title')->label('Titre SEO')->maxLength(70)->helperText('70 caractères maximum.'),
                        Textarea::make('seo_description')->label('Méta-description')->maxLength(300)->rows(3)->helperText('Idéalement 150 à 160 caractères.'),
                    ]),
            ]);
    }
}
