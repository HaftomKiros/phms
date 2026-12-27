<?php

namespace App\Filament\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;

class EnsureUserCanAccessPanel
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        abort_unless($user instanceof User && ($user->isSuperAdmin() || $user->pressMemberships()->exists()), 403, 'You do not belong to any printing press workspace.');

        return $next($request);
    }
}
