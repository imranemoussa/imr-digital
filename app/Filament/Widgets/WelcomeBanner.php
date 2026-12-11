<?php

namespace App\Filament\Widgets;

use App\Enums\LeadStatus;
use App\Models\ContactMessage;
use App\Models\DemoRequest;
use App\Models\ProductRelease;
use Filament\Widgets\Widget;

class WelcomeBanner extends Widget
{
    protected static bool $isLazy = false;

    protected static ?int $sort = -10;

    protected int|string|array $columnSpan = 'full';

    protected string $view = 'filament.widgets.welcome-banner';

    /**
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        $user = auth()->user();
        $hour = (int) now()->format('H');

        return [
            'greeting' => $hour < 18 ? 'Bonjour' : 'Bonsoir',
            'name' => strtok($user->name, ' '),
            'newDemos' => $user->canManageSales() ? DemoRequest::query()->where('status', LeadStatus::New)->count() : null,
            'unread' => $user->canManageSales() ? ContactMessage::query()->unread()->count() : null,
            'pendingReleases' => $user->canManageContent() ? ProductRelease::query()->pending()->count() : null,
        ];
    }
}
