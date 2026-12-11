<?php

namespace App\Filament\Resources\DemoRequests\Pages;

use App\Enums\LeadStatus;
use App\Filament\Resources\DemoRequests\DemoRequestResource;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\ViewRecord;
use Filament\Support\Icons\Heroicon;

class ViewDemoRequest extends ViewRecord
{
    protected static string $resource = DemoRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('email')
                ->label('Répondre par e-mail')
                ->icon(Heroicon::OutlinedEnvelope)
                ->color('gray')
                ->url(fn () => 'mailto:'.$this->record->email.'?subject='.rawurlencode('Votre demande de démonstration'.($this->record->product ? ' '.$this->record->product->name : ''))),
            Action::make('follow')
                ->label('Mettre à jour le suivi')
                ->icon(Heroicon::OutlinedPencilSquare)
                ->fillForm(fn () => $this->record->only(['status', 'assigned_to', 'scheduled_at', 'internal_notes']))
                ->schema(DemoRequestResource::followUpFields())
                ->action(function (array $data) {
                    $this->record->update($data);
                    $this->refreshFormData(['status', 'assigned_to', 'scheduled_at', 'internal_notes']);
                }),
            Action::make('won')
                ->label('Gagnée')
                ->icon(Heroicon::OutlinedTrophy)
                ->color('success')
                ->visible(fn () => ! in_array($this->record->status, [LeadStatus::Won, LeadStatus::Lost], true))
                ->requiresConfirmation()
                ->action(fn () => $this->record->update(['status' => LeadStatus::Won])),
            DeleteAction::make(),
        ];
    }
}
