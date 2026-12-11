<?php

namespace App\Filament\Resources\ProductReleases\Schemas;

use App\Enums\ChangeType;
use App\Enums\ReleaseStatus;
use App\Enums\ReleaseType;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\ToggleButtons;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class ReleaseForm
{
    public static function configure(Schema $schema, bool $withProduct = true): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Group::make([
                    Section::make('Version')
                        ->columns(2)
                        ->schema([
                            Select::make('product_id')
                                ->label('Logiciel')
                                ->relationship('product', 'name')
                                ->required()
                                ->preload()
                                ->visible($withProduct),
                            TextInput::make('version')
                                ->label('Numéro de version')
                                ->placeholder('3.2.0')
                                ->required()
                                ->regex('/^\d+\.\d+(\.\d+)?([-.][A-Za-z0-9.]+)?$/')
                                ->validationMessages(['regex' => 'Format attendu : 1.2.0 (versionnement sémantique).'])
                                ->prefix('v'),
                            TextInput::make('title')->label('Titre')->required()->maxLength(160)->columnSpanFull(),
                            Textarea::make('summary')->label('Résumé')->rows(2)->maxLength(600)->columnSpanFull(),
                        ]),
                    Section::make('Journal des changements')
                        ->description('Publié sur la page « Nouveautés » du logiciel lorsque la version est déployée et publique.')
                        ->schema([
                            Repeater::make('changes')
                                ->hiddenLabel()
                                ->schema([
                                    Select::make('type')->label('Type')->options(ChangeType::class)->default(ChangeType::Added->value)->required()->native(false),
                                    TextInput::make('text')->label('Description')->required()->columnSpan(3),
                                ])
                                ->columns(4)
                                ->reorderableWithButtons()
                                ->addActionLabel('Ajouter un changement')
                                ->defaultItems(1),
                        ]),
                ])->columnSpan(['lg' => 2]),

                Group::make([
                    Section::make('Avancement')
                        ->schema([
                            ToggleButtons::make('status')
                                ->label('Statut')
                                ->options(ReleaseStatus::class)
                                ->default(ReleaseStatus::Planned->value)
                                ->required()
                                ->live(),
                            Select::make('type')->label('Type de version')->options(ReleaseType::class)->default(ReleaseType::Minor->value)->required()->native(false),
                            DatePicker::make('planned_for')->label('Date prévue')->native(false)->displayFormat('d/m/Y'),
                            DateTimePicker::make('released_at')
                                ->label('Déployée le')
                                ->native(false)
                                ->seconds(false)
                                ->displayFormat('d/m/Y H:i')
                                ->helperText('Renseignée automatiquement au passage en « Déployée ».')
                                ->visible(fn (Get $get) => in_array($get('status'), [ReleaseStatus::Released, ReleaseStatus::Released->value], true)),
                            Toggle::make('is_public')->label('Visible sur le site')->default(true)->helperText('Décochez pour une version interne.'),
                        ]),
                ])->columnSpan(['lg' => 1]),
            ]);
    }
}
