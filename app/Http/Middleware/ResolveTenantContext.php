<?php

namespace App\Http\Middleware;

use App\Models\User;
use App\Support\TenantContext;
use Closure;
use Illuminate\Http\Request;
use Laravel\Sanctum\PersonalAccessToken;

/**
 * Resolves the active printing press (tenant) for web sessions and API tokens.
 * The tenant is always derived from an authenticated membership, never from
 * client-supplied ids (SRS section 20).
 */
class ResolveTenantContext
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if ($user instanceof User) {
            if ($request->bearerToken()) {
                $token = PersonalAccessToken::findToken($request->bearerToken());
                TenantContext::resolveForToken($user, $token?->name);
            } else {
                TenantContext::resolveForSession($user);
            }
        }

        return $next($request);
    }
}
