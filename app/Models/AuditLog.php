<?php

namespace App\Models;

use App\Support\TenantContext;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    protected $guarded = ['id'];

    protected $casts = ['old_values' => 'array', 'new_values' => 'array'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function auditable()
    {
        return $this->morphTo();
    }

    protected static function booted(): void
    {
        static::creating(function ($log) {
            // Platform-level actions carry no tenant id.
            $log->printing_press_id = $log->printing_press_id ?? TenantContext::id();
        });
    }

    public function scopeForPress($query, ?int $pressId)
    {
        return $pressId ? $query->where('printing_press_id', $pressId) : $query;
    }

    public static function record(string $action, $model = null, ?array $old = null, ?array $new = null): self
    {
        return static::create([
            'action' => $action,
            'auditable_type' => $model ? $model::class : null,
            'auditable_id' => $model?->id,
            'old_values' => $old,
            'new_values' => $new,
            'user_id' => auth()->id(),
            'ip_address' => request()?->ip(),
            'user_agent' => substr((string) request()?->userAgent(), 0, 250),
        ]);
    }
}
