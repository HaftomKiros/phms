<?php

namespace App\Models;

use App\Models\Concerns\BelongsToPress;
use App\Services\PricingEngine;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use BelongsToPress, HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'tiers' => 'array',
        'design_required' => 'boolean',
        'active' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(ServiceCategory::class, 'service_category_id');
    }

    public function fields()
    {
        return $this->hasMany(ServiceField::class)->orderBy('display_order');
    }

    public function addons()
    {
        return $this->hasMany(ServiceAddon::class);
    }

    public function priceUnit()
    {
        return $this->belongsTo(Unit::class);
    }

    public function measurementUnit()
    {
        return $this->belongsTo(Unit::class);
    }

    public function workflowTemplate()
    {
        return $this->belongsTo(WorkflowTemplate::class);
    }

    public function quoteFor(array $spec, array $options = []): array
    {
        return PricingEngine::calculate($this, $spec, $options);
    }
}
