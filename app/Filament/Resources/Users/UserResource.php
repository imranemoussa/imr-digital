<?php

namespace App\Filament\Resources\Users;

use App\Enums\UserRole;
use App\Filament\Concerns\ForAdmins;
use App\Filament\Resources\Users\Pages\ManageUsers;
use App\Models\User;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Radio;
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
use Illuminate\Validation\Rules\Password;
use UnitEnum;

class UserResource extends Resource
{
    use ForAdmins;

    protected static ?string $model = User::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUsers;

    protected static string|UnitEnum|null $navigationGroup = 'Système';

    protected static ?int $navigationSort = 3;

    protected static ?string $modelLabel = 'utilisateur';

    protected static ?string $pluralModelLabel = 'utilisateurs';

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            TextInput::make('name')->label('Nom')->required()->maxLength(255),
            TextInput::make('job_title')->label('Fonction')->maxLength(120),
            TextInput::make('email')->label('E-mail')->email()->required()->unique(ignoreRecord: true),
            TextInput::make('password')->label('Mot de passe')->password()->revealable()
                ->rule(Password::min(10)->letters()->numbers())
                ->required(fn (string $operation) => $operation === 'create')
                ->dehydrated(fn (?string $state) => filled($state))
                ->helperText(fn (string $operation) => $operation === 'edit' ? 'Laisser vide pour conserver le mot de passe actuel.' : '10 caractères minimum, lettres et chiffres.'),
            Radio::make('role')->label('Rôle')->options(UserRole::class)->descriptions(collect(UserRole::cases())->mapWithKeys(fn (UserRole $role) => [$role->value => $role->getDescription()]))
                ->default(UserRole::Editor->value)->required()
                ->disabled(fn (?User $record) => $record?->is(auth()->user()))
                ->columnSpanFull(),
            FileUpload::make('avatar')->label('Photo')->image()->avatar()->disk('public')->directory('avatars')->visibility('public')->maxSize(1024),
            Toggle::make('is_active')->label('Compte actif')->default(true)->helperText('Un compte désactivé ne peut plus se connecter.')
                ->disabled(fn (?User $record) => $record?->is(auth()->user())),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('avatar')->label('')->disk('public')->circular(),
                TextColumn::make('name')->label('Nom')->searchable()->weight('bold')->description(fn (User $record) => $record->job_title),
                TextColumn::make('email')->label('E-mail')->searchable()->copyable(),
                TextColumn::make('role')->label('Rôle')->badge(),
                ToggleColumn::make('is_active')->label('Actif')->disabled(fn (User $record) => $record->is(auth()->user())),
                TextColumn::make('last_login_at')->label('Dernière connexion')->since()->placeholder('Jamais')->sortable()
                    ->tooltip(fn (User $record) => $record->last_login_ip ? 'IP : '.$record->last_login_ip : null),
            ])
            ->filters([SelectFilter::make('role')->label('Rôle')->options(UserRole::class)])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()->hidden(fn (User $record) => $record->is(auth()->user())),
            ]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageUsers::route('/')];
    }
}
