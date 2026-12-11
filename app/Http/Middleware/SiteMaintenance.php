<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Mode maintenance du site public, activable depuis l'administration
 * (Système › Maintenance & mises à jour). L'administration reste accessible,
 * et un utilisateur connecté continue de voir le site pour le vérifier.
 */
class SiteMaintenance
{
    public function handle(Request $request, Closure $next): Response
    {
        if (setting('maintenance_enabled', false) && ! auth()->check()) {
            return response()->view('errors.maintenance', [
                'message' => setting('maintenance_message'),
                'until' => setting('maintenance_until'),
            ], 503, ['Retry-After' => 3600]);
        }

        return $next($request);
    }
}
