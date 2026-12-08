<?php

namespace App\Http\Middleware;

use Closure;
use Filament\Facades\Filament;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Applies the same access rule as the Filament admin panel
 * (User::canAccessPanel) to routes that live outside the panel,
 * such as the attendance PDF export.
 */
class EnsureUserCanAccessPanel
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || ! $user->canAccessPanel(Filament::getPanel('admin'))) {
            abort(403);
        }

        return $next($request);
    }
}
