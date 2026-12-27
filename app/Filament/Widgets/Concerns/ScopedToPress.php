<?php

namespace App\Filament\Widgets\Concerns;

use App\Support\TenantContext;

/**
 * Resolves the active printing press for widgets.
 * Uses the Livewire hydrate hook (fires on every request after initial mount)
 * and a property initializer to avoid the boot() infinite-loop via WithPagination.
 */
trait ScopedToPress
{
    /**
     * Livewire calls this after component hydration on every subsequent request.
     * It does NOT fire on initial mount — that's handled via initializeScopedToPress().
     */
    public function hydrate(): void
    {
        static::ensurePressResolved();
    }

    /**
     * Livewire calls initializeXxx() for each trait on every mount.
     * Naming convention: initialize + trait name (without namespace).
     */
    public function initializeScopedToPress(): void
    {
        static::ensurePressResolved();
    }

    private static function ensurePressResolved(): void
    {
        if (TenantContext::id() === null) {
            $user = auth()->user();
            if ($user) {
                TenantContext::resolveForSession($user);
            }
        }
    }

    protected function pressId(): ?int
    {
        return TenantContext::id();
    }
}
