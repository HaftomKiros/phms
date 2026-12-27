<?php

namespace App\Services;

use App\Models\BusinessIncomeTaxPeriod;
use App\Models\CustomerPayment;
use App\Models\Expense;
use App\Models\Order;
use App\Models\SalesInvoice;
use App\Models\TaxReturn;
use App\Models\TaxpayerProfile;
use App\Models\VatTransaction;
use App\Models\WithholdingTaxRate;
use App\Models\WithholdingTaxTransaction;
use App\Support\TenantContext;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Ethiopian Tax Service — full ERCA compliance
 *
 * 1. VAT (Value Added Tax)
 *    - Standard rate: 15%
 *    - Registration threshold: ETB 1,000,000 annual turnover
 *    - Output VAT: collected on sales invoices
 *    - Input VAT: paid on purchases
 *    - Monthly declaration due: last day of following month
 *
 * 2. Withholding Tax (WHT)
 *    - Goods purchased from locals: 2%
 *    - Services from residents: 2% (some 15%)
 *    - Imports: 3%
 *    - Rent: 15%
 *    - Dividends: 10%
 *    - Applies when buyer is registered (Category A)
 *
 * 3. Business Income Tax (BIT) / Corporate Tax
 *    - Rate: 30% on taxable income
 *    - Quarterly estimated payments
 *    - Annual declaration due 4 months after fiscal year end
 *    - Ethiopian fiscal year: Hamle 1 (July 7/8) to Sene 30 (July 6/7)
 *
 * 4. Turnover Tax (TOT) — for non-VAT registered
 *    - Goods: 2%
 *    - Services: 10%
 *
 * 5. Taxpayer Categories
 *    - Category A: > ETB 500,000 (must withhold from suppliers)
 *    - Category B: ETB 100,000 – 500,000
 *    - Category C: < ETB 100,000
 */
class EthiopianTaxService
{
    public const VAT_RATE              = 15.0;
    public const VAT_THRESHOLD         = 1_000_000;  // ETB
    public const CORPORATE_TAX_RATE    = 30.0;
    public const TOT_GOODS_RATE        = 2.0;
    public const TOT_SERVICES_RATE     = 10.0;

    /** Default Ethiopian WHT rates (per ERCA directive) */
    public const DEFAULT_WHT_RATES = [
        ['type' => 'goods_purchase',   'description' => 'Goods purchased from local suppliers',          'rate' => 2.0,  'threshold' => 10000],
        ['type' => 'service_local',    'description' => 'Services from resident contractors',             'rate' => 2.0,  'threshold' => 0],
        ['type' => 'service_import',   'description' => 'Services from non-resident / import',            'rate' => 15.0, 'threshold' => 0],
        ['type' => 'rent',             'description' => 'Rental income payments',                         'rate' => 15.0, 'threshold' => 0],
        ['type' => 'dividend',         'description' => 'Dividend distributions',                         'rate' => 10.0, 'threshold' => 0],
        ['type' => 'royalty',          'description' => 'Royalties and intellectual property',            'rate' => 5.0,  'threshold' => 0],
        ['type' => 'interest',         'description' => 'Interest payments',                              'rate' => 5.0,  'threshold' => 0],
        ['type' => 'casual_labour',    'description' => 'Casual / part-time labour',                      'rate' => 2.0,  'threshold' => 0],
        ['type' => 'insurance',        'description' => 'Insurance premiums',                             'rate' => 2.0,  'threshold' => 0],
    ];

    // ─────────────────────────────────────────────────────────────────────
    // SETUP
    // ─────────────────────────────────────────────────────────────────────

    /**
     * Seed default WHT rates for a press (called on press activation or first login).
     */
    public static function seedDefaultRates(int $pressId): void
    {
        foreach (self::DEFAULT_WHT_RATES as $rate) {
            WithholdingTaxRate::withoutGlobalScope('press')
                ->firstOrCreate(
                    ['printing_press_id' => $pressId, 'type' => $rate['type']],
                    [
                        'description'      => $rate['description'],
                        'rate_percent'     => $rate['rate'],
                        'threshold_amount' => $rate['threshold'],
                        'active'           => true,
                    ]
                );
        }
    }

    // ─────────────────────────────────────────────────────────────────────
    // VAT
    // ─────────────────────────────────────────────────────────────────────

    /**
     * Auto-post output VAT when an invoice is issued.
     */
    public static function postOutputVat(SalesInvoice $invoice): ?VatTransaction
    {
        $profile = self::profile($invoice->printing_press_id);
        if (! $profile || ! $profile->vat_registered) return null;

        // Avoid double-posting
        if (VatTransaction::withoutGlobalScope('press')
            ->where('source_type', SalesInvoice::class)
            ->where('source_id', $invoice->id)
            ->where('type', 'output')
            ->exists()) return null;

        $netAmount = (float) $invoice->subtotal - (float) $invoice->discount_total;
        $vatAmount = $profile->vat_inclusive_prices
            ? round($netAmount * self::VAT_RATE / (100 + self::VAT_RATE), 2)
            : round($netAmount * self::VAT_RATE / 100, 2);

        return VatTransaction::create([
            'printing_press_id' => $invoice->printing_press_id,
            'type'              => 'output',
            'period_month'      => $invoice->issued_on
                ? Carbon::parse($invoice->issued_on)->format('Y-m')
                : now()->format('Y-m'),
            'reference'         => $invoice->number,
            'net_amount'        => $netAmount,
            'vat_rate'          => self::VAT_RATE,
            'vat_amount'        => $vatAmount,
            'source_type'       => SalesInvoice::class,
            'source_id'         => $invoice->id,
        ]);
    }

    /**
     * Post input VAT on a purchase (supplier invoice).
     */
    public static function postInputVat(int $pressId, float $netAmount, string $reference, string $period, ?object $source = null): VatTransaction
    {
        $vatAmount = round($netAmount * self::VAT_RATE / 100, 2);
        return VatTransaction::create([
            'printing_press_id' => $pressId,
            'type'              => 'input',
            'period_month'      => $period,
            'reference'         => $reference,
            'net_amount'        => $netAmount,
            'vat_rate'          => self::VAT_RATE,
            'vat_amount'        => $vatAmount,
            'source_type'       => $source ? $source::class : null,
            'source_id'         => $source?->id,
        ]);
    }

    /**
     * Full VAT return for a month.
     */
    public static function vatReturn(int $pressId, string $periodMonth): array
    {
        $output = (float) VatTransaction::withoutGlobalScope('press')
            ->where('printing_press_id', $pressId)->where('type', 'output')
            ->where('period_month', $periodMonth)->sum('vat_amount');

        $input = (float) VatTransaction::withoutGlobalScope('press')
            ->where('printing_press_id', $pressId)->where('type', 'input')
            ->where('period_month', $periodMonth)->sum('vat_amount');

        $payable    = max(0, round($output - $input, 2));
        $refundable = $input > $output ? round($input - $output, 2) : 0;

        $dueDate = Carbon::parse($periodMonth.'-01')->addMonth()->endOfMonth()->toDateString();

        return [
            'period'          => $periodMonth,
            'output_vat'      => round($output, 2),
            'input_vat'       => round($input, 2),
            'vat_payable'     => $payable,
            'vat_refundable'  => $refundable,
            'due_date'        => $dueDate,
            'rate'            => self::VAT_RATE.'%',
        ];
    }

    // ─────────────────────────────────────────────────────────────────────
    // WITHHOLDING TAX
    // ─────────────────────────────────────────────────────────────────────

    /**
     * Calculate withholding on a supplier payment.
     */
    public static function calculateWHT(int $pressId, float $grossAmount, string $type): array
    {
        $rate = WithholdingTaxRate::withoutGlobalScope('press')
            ->where('printing_press_id', $pressId)
            ->where('type', $type)
            ->where('active', true)
            ->first();

        if (!$rate || $grossAmount < (float) $rate->threshold_amount) {
            return ['applicable' => false, 'wht_amount' => 0, 'net_amount' => $grossAmount, 'rate' => 0];
        }

        $whtAmount = round($grossAmount * (float) $rate->rate_percent / 100, 2);
        return [
            'applicable' => true,
            'type'       => $type,
            'rate'       => (float) $rate->rate_percent,
            'wht_amount' => $whtAmount,
            'net_amount' => round($grossAmount - $whtAmount, 2),
            'gross'      => $grossAmount,
        ];
    }

    /**
     * Record a WHT transaction.
     */
    public static function recordWHT(
        int $pressId, string $type, float $grossAmount, string $direction,
        string $counterpartyName, ?string $counterpartyTin, string $date,
        ?string $reference = null, ?object $source = null
    ): ?WithholdingTaxTransaction {
        $calc = self::calculateWHT($pressId, $grossAmount, $type);
        if (!$calc['applicable']) return null;

        $rate = WithholdingTaxRate::withoutGlobalScope('press')
            ->where('printing_press_id', $pressId)->where('type', $type)->first();

        return WithholdingTaxTransaction::create([
            'printing_press_id'       => $pressId,
            'withholding_tax_rate_id' => $rate->id,
            'direction'               => $direction,
            'period_month'            => Carbon::parse($date)->format('Y-m'),
            'counterparty_name'       => $counterpartyName,
            'counterparty_tin'        => $counterpartyTin,
            'gross_amount'            => $grossAmount,
            'wht_rate'                => $calc['rate'],
            'wht_amount'              => $calc['wht_amount'],
            'net_amount'              => $calc['net_amount'],
            'transaction_date'        => $date,
            'reference'               => $reference,
            'source_type'             => $source ? $source::class : null,
            'source_id'               => $source?->id,
        ]);
    }

    /**
     * Monthly WHT summary.
     */
    public static function whtSummary(int $pressId, string $periodMonth): array
    {
        $rows = WithholdingTaxTransaction::withoutGlobalScope('press')
            ->where('printing_press_id', $pressId)
            ->where('period_month', $periodMonth)
            ->selectRaw('direction, SUM(gross_amount) as gross, SUM(wht_amount) as wht, SUM(net_amount) as net, COUNT(*) as txn_count')
            ->groupBy('direction')->get();

        $withheld = $rows->firstWhere('direction', 'withheld');
        $suffered = $rows->firstWhere('direction', 'suffered');

        return [
            'period'              => $periodMonth,
            'withheld_from_suppliers' => [
                'gross'       => round((float) ($withheld?->gross ?? 0), 2),
                'wht_amount'  => round((float) ($withheld?->wht ?? 0), 2),
                'net_paid'    => round((float) ($withheld?->net ?? 0), 2),
                'transactions'=> (int) ($withheld?->txn_count ?? 0),
            ],
            'suffered_from_customers' => [
                'gross'       => round((float) ($suffered?->gross ?? 0), 2),
                'wht_amount'  => round((float) ($suffered?->wht ?? 0), 2),
                'net_received'=> round((float) ($suffered?->net ?? 0), 2),
                'transactions'=> (int) ($suffered?->txn_count ?? 0),
            ],
            'net_wht_payable_to_erca' => round((float) ($withheld?->wht ?? 0), 2),
            'due_date'=> Carbon::parse($periodMonth.'-01')->addMonth()->lastOfMonth()->toDateString(),
        ];
    }

    // ─────────────────────────────────────────────────────────────────────
    // BUSINESS INCOME TAX (Corporate Tax)
    // ─────────────────────────────────────────────────────────────────────

    /**
     * Calculate annual Business Income Tax — optimised to 3 DB queries total.
     */
    public static function calculateBIT(int $pressId, string $taxYear): array
    {
        [$fromYear, $toYear] = explode('/', $taxYear);
        $from = Carbon::createFromDate((int)$fromYear, 7, 8)->startOfDay();
        $to   = Carbon::createFromDate((int)$toYear,   7, 7)->endOfDay();
        $fromM = $from->format('Y-m');
        $toM   = $to->format('Y-m');

        // Single raw query covers revenue + cost of sales + expenses in one round-trip
        $agg = DB::selectOne("
            SELECT
                (SELECT COALESCE(SUM(total),0) FROM orders
                 WHERE printing_press_id=? AND deleted_at IS NULL AND created_at BETWEEN ? AND ?) AS gross_revenue,
                (SELECT COALESCE(SUM(total_cost),0) FROM stock_movements
                 WHERE printing_press_id=? AND type='consumption' AND created_at BETWEEN ? AND ?) AS cost_of_sales,
                (SELECT COALESCE(SUM(amount),0) FROM expenses
                 WHERE printing_press_id=? AND spent_on BETWEEN ? AND ?) AS op_expenses,
                (SELECT COALESCE(SUM(total_gross),0) FROM payroll_runs
                 WHERE printing_press_id=? AND status IN ('approved','paid') AND period_month BETWEEN ? AND ?) AS payroll_cost,
                (SELECT COALESCE(SUM(wht_amount),0) FROM withholding_tax_transactions
                 WHERE printing_press_id=? AND direction='suffered' AND period_month BETWEEN ? AND ?) AS wht_credits
        ", [
            $pressId, $from, $to,
            $pressId, $from, $to,
            $pressId, $from->toDateString(), $to->toDateString(),
            $pressId, $fromM, $toM,
            $pressId, $fromM, $toM,
        ]);

        $grossRevenue      = (float)($agg->gross_revenue ?? 0);
        $costOfSales       = (float)($agg->cost_of_sales ?? 0);
        $grossProfit       = $grossRevenue - $costOfSales;
        $operatingExpenses = (float)($agg->op_expenses ?? 0);
        $payrollCost       = (float)($agg->payroll_cost ?? 0);
        $whtCredits        = (float)($agg->wht_credits ?? 0);
        $totalDeductions   = $operatingExpenses + $payrollCost;
        $taxableIncome     = max(0, $grossProfit - $totalDeductions);
        $taxLiability      = round($taxableIncome * self::CORPORATE_TAX_RATE / 100, 2);
        $netTaxPayable     = max(0, round($taxLiability - $whtCredits, 2));

        return [
            'tax_year'           => $taxYear,
            'fiscal_period'      => ['from' => $from->toDateString(), 'to' => $to->toDateString()],
            'gross_revenue'      => round($grossRevenue, 2),
            'cost_of_sales'      => round($costOfSales, 2),
            'gross_profit'       => round($grossProfit, 2),
            'operating_expenses' => round($operatingExpenses, 2),
            'payroll_cost'       => round($payrollCost, 2),
            'depreciation'       => 0,
            'total_deductions'   => round($totalDeductions, 2),
            'taxable_income'     => round($taxableIncome, 2),
            'tax_rate'           => self::CORPORATE_TAX_RATE.'%',
            'tax_liability'      => $taxLiability,
            'wht_credits'        => round($whtCredits, 2),
            'net_tax_payable'    => $netTaxPayable,
            'due_date'           => Carbon::createFromDate((int)$toYear, 11, 7)->toDateString(),
        ];
    }

    /**
     * Calculate Turnover Tax (for non-VAT registered businesses).
     */
    public static function calculateTOT(float $revenue, bool $isGoods = false): array
    {
        $rate   = $isGoods ? self::TOT_GOODS_RATE : self::TOT_SERVICES_RATE;
        $amount = round($revenue * $rate / 100, 2);
        return ['revenue' => $revenue, 'rate' => $rate.'%', 'tot_amount' => $amount, 'type' => $isGoods ? 'goods' : 'services'];
    }

    // ─────────────────────────────────────────────────────────────────────
    // TAX RETURNS / DECLARATIONS
    // ─────────────────────────────────────────────────────────────────────

    public static function createVatReturn(int $pressId, string $periodMonth): TaxReturn
    {
        $vat = self::vatReturn($pressId, $periodMonth);
        return TaxReturn::firstOrCreate(
            ['printing_press_id' => $pressId, 'tax_type' => 'vat', 'period' => $periodMonth],
            [
                'period_type'     => 'monthly',
                'amount_declared' => $vat['vat_payable'],
                'due_date'        => $vat['due_date'],
                'status'          => 'pending',
                'created_by'      => auth()->id(),
            ]
        );
    }

    public static function createPayrollTaxReturn(int $pressId, string $periodMonth): TaxReturn
    {
        $run = \App\Models\PayrollRun::withoutGlobalScope('press')
            ->where('printing_press_id', $pressId)
            ->where('period_month', $periodMonth)
            ->first();

        $amount = $run ? (float)$run->total_income_tax + (float)$run->total_employer_pension : 0;
        return TaxReturn::firstOrCreate(
            ['printing_press_id' => $pressId, 'tax_type' => 'payroll', 'period' => $periodMonth],
            [
                'period_type'     => 'monthly',
                'amount_declared' => $amount,
                'due_date'        => Carbon::parse($periodMonth.'-01')->addMonth()->day(10)->toDateString(),
                'status'          => $amount > 0 ? 'pending' : 'filed',
                'created_by'      => auth()->id(),
            ]
        );
    }

    public static function createBITReturn(int $pressId, string $taxYear): TaxReturn
    {
        $bit = self::calculateBIT($pressId, $taxYear);
        return TaxReturn::firstOrCreate(
            ['printing_press_id' => $pressId, 'tax_type' => 'income_tax', 'period' => $taxYear],
            [
                'period_type'     => 'annual',
                'amount_declared' => $bit['net_tax_payable'],
                'due_date'        => $bit['due_date'],
                'status'          => 'pending',
                'created_by'      => auth()->id(),
            ]
        );
    }

    /**
     * Full tax calendar — optimised to 3 DB queries (was 36).
     */
    public static function taxCalendar(int $pressId, int $year): array
    {
        $startPeriod = $year.'-01';
        $endPeriod   = $year.'-12';

        // 1. VAT — all 12 months in one GROUP BY query
        $vatRows = DB::select("
            SELECT period_month,
                   SUM(CASE WHEN type='output' THEN vat_amount ELSE 0 END) AS output_vat,
                   SUM(CASE WHEN type='input'  THEN vat_amount ELSE 0 END) AS input_vat
            FROM vat_transactions
            WHERE printing_press_id=? AND period_month BETWEEN ? AND ?
            GROUP BY period_month
        ", [$pressId, $startPeriod, $endPeriod]);
        $vatMap = collect($vatRows)->keyBy('period_month');

        // 2. WHT — all 12 months in one GROUP BY query
        $whtRows = DB::select("
            SELECT period_month,
                   SUM(CASE WHEN direction='withheld' THEN wht_amount ELSE 0 END) AS withheld
            FROM withholding_tax_transactions
            WHERE printing_press_id=? AND period_month BETWEEN ? AND ?
            GROUP BY period_month
        ", [$pressId, $startPeriod, $endPeriod]);
        $whtMap = collect($whtRows)->keyBy('period_month');

        // 3. Payroll — all 12 months in one query
        $payrollRows = DB::select("
            SELECT period_month, total_income_tax, total_employee_pension, total_employer_pension
            FROM payroll_runs
            WHERE printing_press_id=? AND period_month BETWEEN ? AND ?
        ", [$pressId, $startPeriod, $endPeriod]);
        $payrollMap = collect($payrollRows)->keyBy('period_month');

        $calendar = [];
        for ($m = 1; $m <= 12; $m++) {
            $period  = $year.'-'.str_pad($m, 2, '0', STR_PAD_LEFT);
            $dueDate = Carbon::createFromDate($year, $m, 1)->addMonth()->lastOfMonth()->toDateString();

            $vRow = $vatMap->get($period);
            $outVat = (float)($vRow?->output_vat ?? 0);
            $inVat  = (float)($vRow?->input_vat  ?? 0);
            $vatPayable = max(0, round($outVat - $inVat, 2));

            $wRow = $whtMap->get($period);
            $whtPayable = round((float)($wRow?->withheld ?? 0), 2);

            $pRow = $payrollMap->get($period);
            $totalPayroll = $pRow
                ? round((float)$pRow->total_income_tax + (float)$pRow->total_employee_pension + (float)$pRow->total_employer_pension, 2)
                : 0;

            $calendar[] = [
                'month'    => $period,
                'due_date' => $dueDate,
                'vat' => [
                    'payable'  => $vatPayable,
                    'status'   => $vatPayable > 0 ? 'payable' : 'nil',
                ],
                'wht' => [
                    'payable'  => $whtPayable,
                    'status'   => $whtPayable > 0 ? 'payable' : 'nil',
                ],
                'payroll_tax' => [
                    'income_tax'      => $pRow ? (float)$pRow->total_income_tax : 0,
                    'employee_pension'=> $pRow ? (float)$pRow->total_employee_pension : 0,
                    'employer_pension'=> $pRow ? (float)$pRow->total_employer_pension : 0,
                    'total_to_erca'   => $totalPayroll,
                    'due_date'        => Carbon::parse($period.'-01')->addMonth()->day(10)->toDateString(),
                ],
            ];
        }

        return ['year' => $year, 'press_id' => $pressId, 'months' => $calendar];
    }

    // ─────────────────────────────────────────────────────────────────────
    // HELPERS
    // ─────────────────────────────────────────────────────────────────────

    public static function profile(int $pressId): ?TaxpayerProfile
    {
        return TaxpayerProfile::withoutGlobalScope('press')
            ->where('printing_press_id', $pressId)->first();
    }

    public static function ensureProfile(int $pressId): TaxpayerProfile
    {
        return TaxpayerProfile::withoutGlobalScope('press')
            ->firstOrCreate(['printing_press_id' => $pressId], [
                'taxpayer_category' => 'B',
                'vat_registered'    => false,
                'vat_threshold'     => self::VAT_THRESHOLD,
                'sector'            => 'printing',
                'fiscal_year_end'   => '07-07',
            ]);
    }
}
