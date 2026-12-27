<?php

namespace App\Services;

use App\Models\Service;
use App\Models\ServiceAddon;

/**
 * Whitelisted pricing strategies (SRS section 9).
 *
 * No user-entered formulas are ever evaluated. Each supported method is a
 * pure calculation over decimal-safe inputs, and every result becomes an
 * immutable snapshot stored on the quotation/order item.
 */
class PricingEngine
{
    public const METHODS = [
        'fixed', 'per_item', 'area', 'area_qty', 'length', 'weight',
        'package', 'variant', 'page_side', 'setup_plus', 'manual',
    ];

    /**
     * @param array $spec dynamic field values keyed by service field id or slug
     * @param array $options quantity, addon ids, discount_percent, tax_percent, urgent
     * @return array pricing snapshot
     */
    public static function calculate(Service $service, array $spec, array $options = []): array
    {
        $g = fn ($key, $default = 0) => isset($spec[$key]) && is_numeric($spec[$key]) ? (float) $spec[$key] : $default;
        $quantity = max((float) ($options['quantity'] ?? $g('quantity', 1)), 0);
        $rate = (float) $service->rate;
        $method = $service->pricing_method;

        $base = match ($method) {
            'fixed' => (float) $service->rate,
            'per_item' => $quantity * $rate,
            'area' => $g('width') * $g('height') * $rate,
            'area_qty' => $g('width') * $g('height') * $quantity * $rate,
            'length' => $g('length') * $rate,
            'weight' => $g('weight') * $rate,
            'package' => self::packagePrice($service, $quantity),
            'variant' => (float) ($spec['variant_rate'] ?? $rate) * max($quantity, 1),
            'page_side' => $g('pages') * $g('sides', 1) * $quantity * $rate,
            'setup_plus' => (float) $service->setup_fee + ($quantity * $rate),
            'manual' => (float) ($options['manual_price'] ?? ($spec['manual_price'] ?? 0)),
            default => 0.0,
        };

        if ($service->minimum_charge > 0) {
            $base = max($base, (float) $service->minimum_charge);
        }

        $addonsTotal = 0.0;
        $addonSnapshots = [];
        $addonIds = $options['addon_ids'] ?? [];
        if ($service->exists && $addonIds) {
            $addons = ServiceAddon::where('service_id', $service->id)
                ->whereIn('id', (array) $addonIds)
                ->where('active', true)
                ->get();
            foreach ($addons as $addon) {
                $addonAmount = match ($addon->price_type) {
                    'per_unit' => (float) $addon->amount * max($quantity, 1),
                    'per_sqm' => (float) $addon->amount * ($g('width') * $g('height')) * max($quantity, 1),
                    default => (float) $addon->amount,
                };
                $addonsTotal += $addonAmount;
                $addonSnapshots[] = ['id' => $addon->id, 'name' => $addon->name, 'amount' => $addonAmount];
            }
        }

        $rush = ! empty($options['urgent']) ? (float) $service->rush_fee : 0.0;
        $subtotal = round($base + $addonsTotal + $rush, 2);

        $discountPercent = (float) ($options['discount_percent'] ?? 0);
        $discount = round($subtotal * ($discountPercent / 100), 2);
        $afterDiscount = $subtotal - $discount;

        $taxPercent = (float) ($options['tax_percent'] ?? 0);
        $tax = round($afterDiscount * ($taxPercent / 100), 2);
        $total = round($afterDiscount + $tax, 2);

        return [
            'method' => $method,
            'service' => ['id' => $service->id, 'name' => $service->name, 'code' => $service->code],
            'inputs' => [
                'quantity' => $quantity,
                'spec' => $spec,
                'urgent' => ! empty($options['urgent']),
            ],
            'unit_rate' => $rate,
            'setup_fee' => (float) $service->setup_fee,
            'minimum_charge' => (float) $service->minimum_charge,
            'rush_fee' => $rush,
            'base_amount' => round($base, 2),
            'addons' => $addonSnapshots,
            'addons_total' => round($addonsTotal, 2),
            'discount_percent' => $discountPercent,
            'discount_amount' => $discount,
            'tax_percent' => $taxPercent,
            'tax_amount' => $tax,
            'subtotal' => $subtotal,
            'total' => $total,
            'calculated_at' => now()->toIso8601String(),
        ];
    }

    protected static function packagePrice(Service $service, float $quantity): float
    {
        $tiers = $service->tiers ?? [];
        foreach ($tiers as $tier) {
            $min = (float) ($tier['min'] ?? 0);
            $max = isset($tier['max']) ? (float) $tier['max'] : INF;
            if ($quantity >= $min && $quantity <= $max) {
                $price = (float) ($tier['price'] ?? 0);

                return $tier['per_package'] ?? true ? $price * max($quantity, 1) : $price;
            }
        }

        return $quantity * (float) $service->rate;
    }
}
