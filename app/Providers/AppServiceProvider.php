<?php

namespace App\Providers;

use App\Models\ActivityLog;
use App\Models\User;
use App\Support\Seo;
use App\View\Composers\LayoutComposer;
use Illuminate\Auth\Events\Login;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->scoped(Seo::class);
        $this->app->scoped(LayoutComposer::class);
    }

    public function boot(): void
    {
        Model::shouldBeStrict(! $this->app->isProduction());

        Paginator::defaultView('partials.pagination');

        // Formulaires publics (démo, contact) : limite les abus par adresse IP.
        RateLimiter::for('forms', fn (Request $request) => [
            Limit::perMinute(3)->by($request->ip()),
            Limit::perDay(20)->by($request->ip()),
        ]);

        View::composer(['partials.header', 'partials.footer'], LayoutComposer::class);

        // Journal des connexions à l'administration.
        Event::listen(Login::class, function (Login $event) {
            if (! $event->user instanceof User) {
                return;
            }

            $event->user->forceFill([
                'last_login_at' => now(),
                'last_login_ip' => request()->ip(),
            ])->saveQuietly();

            ActivityLog::query()->create([
                'user_id' => $event->user->id,
                'event' => 'login',
                'description' => 'Connexion à l\'administration',
                'ip_address' => request()->ip(),
            ]);
        });
    }
}
