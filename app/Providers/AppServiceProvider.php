<?php

namespace App\Providers;

use App\Support\PermissionCatalog;
use App\Support\TenantContext;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(TenantContext::class);
    }

    public function boot(): void
    {
        // API rate limiting for the /api/v1 surface.
        \Illuminate\Support\Facades\RateLimiter::for('api', function (\Illuminate\Http\Request $request) {
            return \Illuminate\Cache\RateLimiting\Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });

        // Dynamic permission gates derived from the role matrix (SRS section 4).
        Gate::before(function ($user, $ability) {
            if ($user instanceof \App\Models\User && $user->isSuperAdmin()) {
                // Super Admin has NO press selected → only allow platform-level abilities
                if (TenantContext::id() === null) {
                    // Always allowed for Super Admin regardless of press context:
                    // - Platform management (presses)
                    // - Catalogue (services, units — admin can set up catalogue before entering a press)
                    $platformAbilities = [
                        'presses.view', 'presses.manage',
                        'services.view', 'services.manage',
                        'pricing.manage',
                    ];
                    if (in_array($ability, $platformAbilities, true)) {
                        return true;
                    }
                    // All other press-level abilities denied — admin must Enter a press first
                    return false;
                }
                // Super Admin inside a press → allow everything
                return true;
            }

            return null;
        });

        foreach (PermissionCatalog::allPermissions() as $permission) {
            Gate::define($permission, function ($user) use ($permission) {
                // Auto-resolve press context if not yet set (Livewire re-renders bypass middleware)
                if (TenantContext::id() === null) {
                    TenantContext::resolveForSession($user);
                }

                $role = TenantContext::membership()?->role;

                if (! $role) {
                    return false;
                }

                return in_array($permission, PermissionCatalog::matrix()[$role] ?? [], true);
            });
        }    }
}
