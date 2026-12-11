<?php

namespace App\Filament\Pages;

use App\Filament\Concerns\ForAdmins;
use App\Models\ActivityLog;
use App\Models\Setting;
use BackedEnum;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

/**
 * Paramètres éditoriaux et coordonnées du site, stockés en base (table settings).
 */
class SiteSettings extends Page
{
    use ForAdmins;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedAdjustmentsHorizontal;

    protected static string|UnitEnum|null $navigationGroup = 'Système';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Paramètres du site';

    protected static ?string $title = 'Paramètres du site';

    protected string $view = 'filament.pages.site-settings';

    /** @var array<string, mixed> */
    public ?array $data = [];

    /**
     * Clés gérées par ce formulaire, avec leur valeur par défaut.
     *
     * @return array<string, mixed>
     */
    protected function defaults(): array
    {
        return [
            'company_email' => config('company.email'),
            'company_sales_email' => config('company.sales_email'),
            'company_phone' => config('company.phone'),
            'company_address' => config('company.address'),
            'support_email' => 'support@imr-digital.com',
            'opening_hours' => 'Du lundi au vendredi, de 8 h à 18 h',
            'notification_emails' => config('company.sales_email'),
            'hero_badge' => 'Nouveau',
            'hero_badge_text' => 'Découvrez la suite logicielle IMR Digital',
            'hero_title' => 'Des logiciels qui font avancer votre organisation',
            'hero_highlight' => 'avancer',
            'hero_subtitle' => 'IMR Digital conçoit des logiciels de gestion robustes — documents, ventes, écoles, distribution — et développe vos solutions web et mobiles sur mesure.',
            'home_stats' => [
                ['value' => '150', 'suffix' => '+', 'label' => 'Organisations clientes'],
                ['value' => '4', 'suffix' => '', 'label' => 'Logiciels édités'],
                ['value' => '99.9', 'suffix' => ' %', 'label' => 'Disponibilité de nos plateformes'],
                ['value' => '24', 'suffix' => ' h', 'label' => 'Délai de réponse du support'],
            ],
            'clients_title' => 'Ils nous font confiance',
            'announcement_enabled' => false,
            'announcement_text' => null,
            'announcement_url' => null,
            'about_title' => null,
            'about_text' => null,
            'footer_text' => null,
            'social_linkedin' => null,
            'social_facebook' => null,
            'social_x' => null,
            'social_youtube' => null,
            'legal_registration' => null,
            'legal_director' => null,
            'legal_host' => null,
            'seo_tagline' => 'Logiciels de gestion & solutions digitales',
            'seo_description' => null,
        ];
    }

    public function mount(): void
    {
        $stored = Setting::all_cached();

        $this->form->fill(collect($this->defaults())
            ->mapWithKeys(fn ($default, $key) => [$key => $stored[$key] ?? $default])
            ->all());
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->components([
                Tabs::make('Paramètres')->persistTabInQueryString()->tabs([
                    Tab::make('Entreprise')->icon(Heroicon::OutlinedBuildingOffice)->schema([
                        Section::make('Coordonnées')->description('Affichées dans le pied de page, la page contact et les données structurées.')->columns(2)->schema([
                            TextInput::make('company_email')->label('E-mail de contact')->email()->required(),
                            TextInput::make('company_sales_email')->label('E-mail commercial')->email(),
                            TextInput::make('company_phone')->label('Téléphone')->tel()->required(),
                            TextInput::make('support_email')->label('E-mail du support')->email(),
                            Textarea::make('company_address')->label('Adresse')->rows(2)->required(),
                            TextInput::make('opening_hours')->label('Horaires'),
                        ]),
                        Section::make('Notifications')->schema([
                            TextInput::make('notification_emails')
                                ->label('Destinataires des demandes')
                                ->helperText('Adresses qui reçoivent les demandes de démo et messages, séparées par des virgules.')
                                ->required(),
                        ]),
                    ]),
                    Tab::make('Accueil')->icon(Heroicon::OutlinedHome)->schema([
                        Section::make('En-tête de la page d\'accueil')->columns(2)->schema([
                            TextInput::make('hero_badge')->label('Pastille')->maxLength(20),
                            TextInput::make('hero_badge_text')->label('Texte de la pastille')->maxLength(80),
                            TextInput::make('hero_title')->label('Titre principal')->required()->maxLength(120)->columnSpanFull(),
                            TextInput::make('hero_highlight')->label('Mot mis en couleur')->helperText('Doit figurer dans le titre.'),
                            TextInput::make('clients_title')->label('Titre du bandeau clients'),
                            Textarea::make('hero_subtitle')->label('Sous-titre')->rows(3)->maxLength(300)->columnSpanFull(),
                        ]),
                        Section::make('Chiffres clés')->schema([
                            Repeater::make('home_stats')->hiddenLabel()->schema([
                                TextInput::make('value')->label('Valeur (nombre)')->required()->numeric(),
                                TextInput::make('suffix')->label('Suffixe')->placeholder('+, %, h…'),
                                TextInput::make('label')->label('Libellé')->required(),
                            ])->columns(3)->maxItems(4)->reorderableWithButtons()->addActionLabel('Ajouter un chiffre'),
                        ]),
                    ]),
                    Tab::make('Annonce')->icon(Heroicon::OutlinedMegaphone)->schema([
                        Section::make('Bandeau d\'annonce')->description('Message affiché tout en haut de chaque page (lancement, nouvelle version, événement…).')->schema([
                            Toggle::make('announcement_enabled')->label('Afficher le bandeau')->live(),
                            TextInput::make('announcement_text')->label('Message')->maxLength(160)->required(fn ($get) => (bool) $get('announcement_enabled')),
                            TextInput::make('announcement_url')->label('Lien')->url(),
                        ]),
                    ]),
                    Tab::make('Contenus')->icon(Heroicon::OutlinedDocumentText)->schema([
                        Section::make('Page À propos')->schema([
                            TextInput::make('about_title')->label('Titre « Notre histoire »'),
                            Textarea::make('about_text')->label('Texte')->helperText('Séparez les paragraphes par une ligne vide. Vide = texte par défaut.')->rows(8),
                        ]),
                        Section::make('Pied de page')->schema([
                            Textarea::make('footer_text')->label('Présentation courte')->rows(3)->maxLength(300),
                        ]),
                    ]),
                    Tab::make('Réseaux sociaux')->icon(Heroicon::OutlinedShare)->schema([
                        Section::make()->columns(2)->schema([
                            TextInput::make('social_linkedin')->label('LinkedIn')->url(),
                            TextInput::make('social_facebook')->label('Facebook')->url(),
                            TextInput::make('social_x')->label('X (Twitter)')->url(),
                            TextInput::make('social_youtube')->label('YouTube')->url(),
                        ]),
                    ]),
                    Tab::make('Légal & SEO')->icon(Heroicon::OutlinedScale)->schema([
                        Section::make('Mentions légales')->schema([
                            TextInput::make('legal_registration')->label('Immatriculation (RCCM, NIF…)'),
                            TextInput::make('legal_director')->label('Directeur de la publication'),
                            Textarea::make('legal_host')->label('Hébergeur')->rows(2),
                        ]),
                        Section::make('Référencement par défaut')->schema([
                            TextInput::make('seo_tagline')->label('Slogan (titre de la page d\'accueil)')->maxLength(70),
                            Textarea::make('seo_description')->label('Méta-description par défaut')->rows(3)->maxLength(300),
                        ]),
                    ]),
                ]),
            ]);
    }

    public function save(): void
    {
        $data = $this->form->getState();

        Setting::store($data);
        ActivityLog::record('settings', 'Paramètres du site mis à jour');

        Notification::make()->title('Paramètres enregistrés')->success()->send();
    }
}
