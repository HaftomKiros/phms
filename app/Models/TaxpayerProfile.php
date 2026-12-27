<?php

namespace App\Models;

use App\Models\Concerns\BelongsToPress;
use Illuminate\Database\Eloquent\Model;

class TaxpayerProfile extends Model
{
    use BelongsToPress;
    protected $guarded = ['id'];
    protected $casts = ['vat_registered' => 'boolean', 'vat_inclusive_prices' => 'boolean', 'vat_registration_date' => 'date'];

    public function press() { return $this->belongsTo(PrintingPress::class, 'printing_press_id'); }

    public function isVatRegistered(): bool { return (bool) $this->vat_registered; }
    public function categoryLabel(): string {
        return match($this->taxpayer_category) {
            'A' => 'Category A (Turnover > ETB 500,000)',
            'B' => 'Category B (ETB 100,000 – 500,000)',
            'C' => 'Category C (Turnover < ETB 100,000)',
            default => $this->taxpayer_category,
        };
    }
}
