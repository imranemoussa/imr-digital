<?php

namespace App\Filament\Widgets;

use App\Enums\LeadStatus;
use App\Filament\Resources\ContactMessages\ContactMessageResource;
use App\Filament\Resources\DemoRequests\DemoRequestResource;
use App\Models\ContactMessage;
use App\Models\DemoRequest;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class CommercialOverview extends StatsOverviewWidget
{
    protected static bool $isLazy = false;

    protected static ?int $sort = 1;

    protected ?string $pollingInterval = '60s';

    public static function canView(): bool
    {
        return auth()->user()?->canManageSales() ?? false;
    }

    protected function getStats(): array
    {
        $thisMonth = DemoRequest::query()->where('created_at', '>=', now()->startOfMonth())->count();
        $lastMonth = DemoRequest::query()->whereBetween('created_at', [now()->subMonthNoOverflow()->startOfMonth(), now()->subMonthNoOverflow()->endOfMonth()])->count();
        $trend = $lastMonth > 0 ? round(($thisMonth - $lastMonth) / $lastMonth * 100) : null;

        $closed = DemoRequest::query()->whereIn('status', [LeadStatus::Won, LeadStatus::Lost])->count();
        $won = DemoRequest::query()->where('status', LeadStatus::Won)->count();
        $conversion = $closed > 0 ? round($won / $closed * 100) : 0;

        $new = DemoRequest::query()->where('status', LeadStatus::New)->count();
        $unread = ContactMessage::query()->unread()->count();

        return [
            Stat::make('Demandes de démo ce mois', $thisMonth)
                ->description($trend === null ? 'Premier mois de suivi' : ($trend >= 0 ? "+{$trend} % vs mois dernier" : "{$trend} % vs mois dernier"))
                ->descriptionIcon($trend !== null && $trend < 0 ? Heroicon::ArrowTrendingDown : Heroicon::ArrowTrendingUp)
                ->color($trend !== null && $trend < 0 ? 'danger' : 'success')
                ->chart($this->monthlySeries())
                ->url(DemoRequestResource::getUrl('index')),
            Stat::make('À traiter', $new)
                ->description('nouvelles demandes non contactées')
                ->descriptionIcon(Heroicon::OutlinedSparkles)
                ->color($new > 0 ? 'warning' : 'gray')
                ->url(DemoRequestResource::getUrl('index', ['tab' => 'new'])),
            Stat::make('Taux de conversion', $conversion.' %')
                ->description("{$won} gagnée(s) sur {$closed} clôturée(s)")
                ->descriptionIcon(Heroicon::OutlinedTrophy)
                ->color('primary'),
            Stat::make('Messages non lus', $unread)
                ->description(ContactMessage::query()->where('created_at', '>=', now()->subDays(30))->count().' reçus sur 30 jours')
                ->descriptionIcon(Heroicon::OutlinedEnvelope)
                ->color($unread > 0 ? 'warning' : 'gray')
                ->url(ContactMessageResource::getUrl('index')),
        ];
    }

    /**
     * @return list<int>
     */
    protected function monthlySeries(): array
    {
        $dates = DemoRequest::query()->where('created_at', '>=', now()->subMonths(6)->startOfMonth())->pluck('created_at');

        return collect(range(6, 0))
            ->map(fn (int $i) => $dates->filter(fn ($date) => $date->isSameMonth(now()->subMonthsNoOverflow($i)))->count())
            ->all();
    }
}
