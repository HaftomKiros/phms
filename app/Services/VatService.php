<?php

namespace App\Services;

use App\Models\SalesInvoice;
use App\Models\VatTransaction;
use App\Support\TenantContext;

/**
 * Ethiopian VAT — standard rate 15%.
 * Businesses with annual turnover > ETB 1,000,000 must register for VAT.
 *
 * Output VAT  = VAT collected from customers on sales invoices.
 * Input VAT   = VAT paid to suppliers on purchase invoices.
 * VAT Payable = Output VAT − Input VAT  (paid to ERCA monthly).
 */
class VatService
{
    public const STANDARD_RATE = 15.0;

    /**
     * Record output VAT when an invoice is issued.
     */
    public static function recordOutput(SalesInvoice $invoice): VatTransaction
    {
        $net = (float) $invoice->subtotal - (float) $invoice->discount_total;
        $vat = round($net * self::STANDARD_RATE / 100, 2);

        return VatTransaction::create([
            'type'         => 'output',
            'period_month' => $invoice->issued_on
                ? $invoice->issued_on->format('Y-m')
                : now()->format('Y-m'),
            'reference'    => $invoice->number,
            'net_amount'   => $net,
            'vat_rate'     => self::STANDARD_RATE,
            'vat_amount'   => $vat,
            'source_type'  => SalesInvoice::class,
            'source_id'    => $invoice->id,
        ]);
    }

    /**
     * Monthly VAT summary for a press and period.
     */
    public static function monthlySummary(int $pressId, string $periodMonth): array
    {
        $output = (float) VatTransaction::withoutGlobalScope('press')
            ->where('printing_press_id', $pressId)
            ->where('period_month', $periodMonth)
            ->where('type', 'output')
            ->sum('vat_amount');

        $input = (float) VatTransaction::withoutGlobalScope('press')
            ->where('printing_press_id', $pressId)
            ->where('period_month', $periodMonth)
            ->where('type', 'input')
            ->sum('vat_amount');

        $payable = max(0, round($output - $input, 2));

        return [
            'period'          => $periodMonth,
            'output_vat'      => round($output, 2),
            'input_vat'       => round($input, 2),
            'vat_payable'     => $payable,
            'vat_refundable'  => $input > $output ? round($input - $output, 2) : 0,
        ];
    }

    /**
     * Annual VAT report (12 months).
     */
    public static function annualSummary(int $pressId, int $year): array
    {
        $months = [];
        for ($m = 1; $m <= 12; $m++) {
            $period   = $year.'-'.str_pad($m, 2, '0', STR_PAD_LEFT);
            $months[] = self::monthlySummary($pressId, $period);
        }

        $totalOutput  = array_sum(array_column($months, 'output_vat'));
        $totalInput   = array_sum(array_column($months, 'input_vat'));
        $totalPayable = array_sum(array_column($months, 'vat_payable'));

        return [
            'year'           => $year,
            'months'         => $months,
            'annual_output'  => round($totalOutput, 2),
            'annual_input'   => round($totalInput, 2),
            'annual_payable' => round($totalPayable, 2),
        ];
    }
}
