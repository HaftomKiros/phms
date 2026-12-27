<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PressMembership extends Model
{
    protected $guarded = ['id'];

    protected $casts = ['is_default' => 'boolean'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function printingPress()
    {
        return $this->belongsTo(PrintingPress::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function roleLabel(): string
    {
        return \App\Support\PermissionCatalog::ROLE_LABELS[$this->role]
            ?? ucfirst(str_replace('_', ' ', $this->role));
    }
}
