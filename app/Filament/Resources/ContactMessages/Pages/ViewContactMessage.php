<?php

namespace App\Filament\Resources\ContactMessages\Pages;

use App\Filament\Resources\ContactMessages\ContactMessageResource;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\ViewRecord;
use Filament\Support\Icons\Heroicon;

class ViewContactMessage extends ViewRecord
{
    protected static string $resource = ContactMessageResource::class;

    public function mount(int|string $record): void
    {
        parent::mount($record);

        $this->record->markAsRead();
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('reply')
                ->label('Répondre')
                ->icon(Heroicon::OutlinedArrowUturnLeft)
                ->url(fn () => 'mailto:'.$this->record->email.'?subject='.rawurlencode('Re : '.$this->record->subject)),
            Action::make('replied')
                ->label('Marquer comme répondu')
                ->icon(Heroicon::OutlinedCheck)
                ->color('gray')
                ->visible(fn () => $this->record->replied_at === null)
                ->action(fn () => $this->record->forceFill(['replied_at' => now()])->save()),
            DeleteAction::make(),
        ];
    }
}
