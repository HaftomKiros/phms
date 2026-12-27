<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuotationItem extends Model
{
    protected $guarded = ['id'];

    protected $casts = ['specification' => 'array', 'pricing_snapshot' => 'array'];

    public function quotation()
    {
        return $this->belongsTo(Quotation::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    /** Build the item from dynamic service fields + pricing engine snapshot. */
    public static function buildFor(Quotation $quotation, Service $service, array $spec, array $options = []): self
    {
        $snapshot = \App\Services\PricingEngine::calculate($service, $spec, $options);

        $item = static::create([
            'quotation_id' => $quotation->id,
            'service_id' => $service->id,
            'specification' => $spec,
            'pricing_snapshot' => $snapshot,
            'quantity' => $snapshot['inputs']['quantity'],
            'unit_price' => $service->rate,
            'total' => $snapshot['total'],
        ]);

        return $item;
    }
}
