<?php

namespace App\Filament\Resources\DemoRequests\Pages;

use App\Enums\LeadStatus;
use App\Filament\Resources\DemoRequests\DemoRequestResource;
use App\Models\DemoRequest;
use Filament\Actions\Action;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ListDemoRequests extends ListRecords
{
    protected static string $resource = DemoRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('export')
                ->label('Exporter (CSV)')
                ->icon(Heroicon::OutlinedArrowDownTray)
                ->color('gray')
                ->action(fn (): StreamedResponse => response()->streamDownload(function () {
                    $out = fopen('php://output', 'w');
                    fwrite($out, "\xEF\xBB\xBF");
                    fputcsv($out, ['Date', 'Logiciel', 'Organisation', 'Nom', 'Fonction', 'E-mail', 'Téléphone', 'Taille', 'Statut', 'Commercial'], ';');
                    DemoRequest::query()->with(['product', 'assignee'])->latest()->each(fn (DemoRequest $demo) => fputcsv($out, [
                        $demo->created_at->format('d/m/Y H:i'), $demo->product?->name, $demo->company, $demo->full_name, $demo->job_title,
                        $demo->email, $demo->phone, $demo->company_size, $demo->status->getLabel(), $demo->assignee?->name,
                    ], ';'));
                    fclose($out);
                }, 'demandes-demo-'.now()->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8'])),
        ];
    }

    public function getTabs(): array
    {
        $tabs = ['all' => Tab::make('Toutes')];

        foreach (LeadStatus::cases() as $status) {
            $count = DemoRequest::query()->where('status', $status)->count();
            $tabs[$status->value] = Tab::make($status->getLabel())
                ->icon($status->getIcon())
                ->badge($count ?: null)
                ->badgeColor($status->getColor())
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', $status));
        }

        return $tabs;
    }
}
