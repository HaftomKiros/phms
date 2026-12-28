<?php

namespace App\Filament\Resources;

use App\Support\TenantContext;
use Filament\Resources\Resource;
use Illuminate\Database\Eloquent\Builder;

/**
 * Base resource for tenant-owned records.
 * Every query is scoped to the active printing press and
 * new records automatically inherit the tenant id.
 */
abstract class PhmsResource extends Resource
{
    /**
     * Ensure TenantContext is resolved on every Livewire hydration.
     * This runs before any Filament resource method (mount, query, mutate…).
     */
    public function boot(): void
    {
        static::ensurePress();
    }

    public function hydrate(): void
    {
        static::ensurePress();
    }

    protected static function ensurePress(): void
    {
        if (TenantContext::id() === null && ($user = auth()->user())) {
            TenantContext::resolveForSession($user);
        }
    }

    public static function getEloquentQuery(): Builder
    {
        static::ensurePress();

        $query   = parent::getEloquentQuery();
        $pressId = TenantContext::id();

        if ($pressId !== null) {
            $table = $query->getModel()->getTable();
            $query->where("{$table}.printing_press_id", $pressId);
        }

        return $query;
    }

    public static function mutateFormDataBeforeCreate(array $data): array
    {
        static::ensurePress();

        $pressId = TenantContext::id();

        if ($pressId !== null) {
            $data['printing_press_id'] = $pressId;
        }

        return $data;
    }

    public static function mutateFormDataBeforeSave(array $data): array
    {
        // Never allow printing_press_id to be changed via form data
        unset($data['printing_press_id']);
        return $data;
    }
}
