<?php

namespace App\Filament\Resources;

use App\Support\TenantContext;
use Filament\Resources\Resource;
use Illuminate\Database\Eloquent\Builder;

/**
 * Base resource for tenant-owned records: every query is scoped to the
 * active printing press and new records inherit the tenant id (SRS 20).
 */
abstract class PhmsResource extends Resource
{
    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();

        $pressId = TenantContext::id();

        if ($pressId !== null) {
            // Resolve the real table name from the model instance,
            // not from getModel() which returns the class name string.
            $table = $query->getModel()->getTable();
            $query->where("{$table}.printing_press_id", $pressId);
        }

        return $query;
    }

    public static function mutateFormDataBeforeCreate(array $data): array
    {
        $data['printing_press_id'] = TenantContext::id();

        return $data;
    }
}
