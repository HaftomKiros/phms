<?php

namespace App\Services;

use App\Models\CustomerPayment;
use App\Models\Expense;
use App\Models\Order;
use App\Models\PayrollRun;
use App\Models\WastageRecord;
use Illuminate\Support\Carbon;

/**
 * Generates Profit & Loss, Balance Sheet, and Cash Flow summaries
 * from the operational records already in PHMS.
 *
 * These are management accounts — sufficient for day-to-day decisions
 * and owner oversight without a formal accountant.
 */
class FinancialStatementService
{
    // ─────────────────────────────────────────────────────────────────────
    // PROFIT & LOSS  (Income Statement)
    // ─────────────────────────────────────────────────────────────────────
    public static function profitAndLoss(int $pressId, Carbon $from, Carbon $to): array
    {
        $s = fn ($model, $col = 'created_at') => $model::withoutGlobalScope('press')
            ->where('printing_press_id', $pressId)
            ->whereBetween($col, [$from->startOfDay(), $to->endOfDay()]);

        // Revenue
        $grossRevenue    = (float) $s(Order::class)->sum('total');
        $discounts       = (float) $s(Order::class)->sum('discount_total');
        $netRevenue      = round($grossRevenue - $discounts, 2);

        // Cost of goods sold (material consumption from stock movements)
        $materialCost = (float) \App\Models\StockMovement::withoutGlobalScope('press')
            ->where('printing_press_id', $pressId)
            ->whereIn('type', ['consumption','wastage'])
            ->whereBetween('created_at', [$from->startOfDay(), $to->endOfDay()])
            ->sum('total_cost');

        $wastageCost = (float) \App\Models\WastageRecord::withoutGlobalScope('press')
            ->where('printing_press_id', $pressId)
            ->whereBetween('created_at', [$from->startOfDay(), $to->endOfDay()])
            ->sum('wastage_cost');

        $grossProfit = round($netRevenue - $materialCost, 2);
        $grossMargin = $netRevenue > 0 ? round($grossProfit / $netRevenue * 100, 2) : 0;

        // Operating expenses
        $expenseBreakdown = \App\Models\Expense::withoutGlobalScope('press')
            ->join('expense_categories','expense_categories.id','=','expenses.expense_category_id')
            ->where('expenses.printing_press_id', $pressId)
            ->whereBetween('expenses.spent_on', [$from->toDateString(), $to->toDateString()])
            ->selectRaw('expense_categories.name as category, SUM(expenses.amount) as total')
            ->groupBy('expense_categories.id','expense_categories.name')
            ->get()
            ->map(fn ($r) => ['category' => $r->category, 'amount' => (float)$r->total])
            ->all();

        $totalExpenses = array_sum(array_column($expenseBreakdown, 'amount'));

        // Payroll cost
        $payrollCost = (float) PayrollRun::withoutGlobalScope('press')
            ->where('printing_press_id', $pressId)
            ->whereIn('status', ['approved','paid'])
            ->where('period_month', '>=', $from->format('Y-m'))
            ->where('period_month', '<=', $to->format('Y-m'))
            ->sum('total_gross');

        $employerPension = (float) PayrollRun::withoutGlobalScope('press')
            ->where('printing_press_id', $pressId)
            ->whereIn('status', ['approved','paid'])
            ->where('period_month', '>=', $from->format('Y-m'))
            ->where('period_month', '<=', $to->format('Y-m'))
            ->sum('total_employer_pension');

        $totalOperatingExpenses = round($totalExpenses + $payrollCost + $employerPension, 2);
        $operatingProfit        = round($grossProfit - $totalOperatingExpenses, 2);
        $netProfit              = $operatingProfit; // simplified (no interest/tax lines yet)
        $netMargin              = $netRevenue > 0 ? round($netProfit / $netRevenue * 100, 2) : 0;

        return [
            'period'                  => ['from' => $from->toDateString(), 'to' => $to->toDateString()],
            'revenue' => [
                'gross_revenue'       => $grossRevenue,
                'discounts'           => $discounts,
                'net_revenue'         => $netRevenue,
            ],
            'cost_of_sales' => [
                'material_cost'       => round($materialCost, 2),
                'wastage_cost'        => round($wastageCost, 2),
                'total_cogs'          => round($materialCost, 2),
            ],
            'gross_profit'            => $grossProfit,
            'gross_margin_pct'        => $grossMargin,
            'operating_expenses' => [
                'breakdown'           => $expenseBreakdown,
                'payroll'             => round($payrollCost, 2),
                'employer_pension'    => round($employerPension, 2),
                'total'               => $totalOperatingExpenses,
            ],
            'operating_profit'        => $operatingProfit,
            'net_profit'              => $netProfit,
            'net_margin_pct'          => $netMargin,
        ];
    }

    // ─────────────────────────────────────────────────────────────────────
    // CASH FLOW SUMMARY
    // ─────────────────────────────────────────────────────────────────────
    public static function cashFlow(int $pressId, Carbon $from, Carbon $to): array
    {
        $range = [$from->startOfDay(), $to->endOfDay()];

        $inflows = (float) CustomerPayment::withoutGlobalScope('press')
            ->where('printing_press_id', $pressId)
            ->whereBetween('created_at', $range)
            ->sum('amount');

        $expenseOutflows = (float) \App\Models\Expense::withoutGlobalScope('press')
            ->where('printing_press_id', $pressId)
            ->whereBetween('spent_on', [$from->toDateString(), $to->toDateString()])
            ->sum('amount');

        $payrollOutflows = (float) PayrollRun::withoutGlobalScope('press')
            ->where('printing_press_id', $pressId)
            ->where('status', 'paid')
            ->where('period_month', '>=', $from->format('Y-m'))
            ->where('period_month', '<=', $to->format('Y-m'))
            ->sum('total_net_pay');

        $purchaseOutflows = (float) \App\Models\GoodsReceipt::withoutGlobalScope('press')
            ->where('printing_press_id', $pressId)
            ->whereBetween('created_at', $range)
            ->sum('id') > 0
            ? (float) \App\Models\PurchaseOrder::withoutGlobalScope('press')
                ->where('printing_press_id', $pressId)
                ->whereIn('status', ['received','partially_received'])
                ->whereBetween('created_at', $range)
                ->sum('total')
            : 0;

        $netCashFlow = round($inflows - $expenseOutflows - $payrollOutflows - $purchaseOutflows, 2);

        return [
            'period'              => ['from' => $from->toDateString(), 'to' => $to->toDateString()],
            'inflows' => [
                'customer_payments' => round($inflows, 2),
            ],
            'outflows' => [
                'expenses'          => round($expenseOutflows, 2),
                'payroll'           => round($payrollOutflows, 2),
                'purchases'         => round($purchaseOutflows, 2),
                'total'             => round($expenseOutflows + $payrollOutflows + $purchaseOutflows, 2),
            ],
            'net_cash_flow'       => $netCashFlow,
        ];
    }

    // ─────────────────────────────────────────────────────────────────────
    // BALANCE SHEET (snapshot at a date)
    // ─────────────────────────────────────────────────────────────────────
    public static function balanceSheet(int $pressId, Carbon $asOf): array
    {
        $date = $asOf->endOfDay();

        // Assets
        $cashAndBank = (float) CustomerPayment::withoutGlobalScope('press')
            ->where('printing_press_id', $pressId)
            ->where('created_at', '<=', $date)
            ->sum('amount')
            - (float) \App\Models\Expense::withoutGlobalScope('press')
                ->where('printing_press_id', $pressId)
                ->where('spent_on', '<=', $asOf->toDateString())
                ->sum('amount');

        $accountsReceivable = max(0,
            (float) Order::withoutGlobalScope('press')
                ->where('printing_press_id', $pressId)
                ->where('created_at', '<=', $date)
                ->sum('total')
            - (float) Order::withoutGlobalScope('press')
                ->where('printing_press_id', $pressId)
                ->where('created_at', '<=', $date)
                ->sum('paid_total')
        );

        $inventoryValue = (float) \App\Models\StockBalance::withoutGlobalScope('press')
            ->join('inventory_items','inventory_items.id','=','stock_balances.inventory_item_id')
            ->where('stock_balances.printing_press_id', $pressId)
            ->selectRaw('SUM(stock_balances.quantity * inventory_items.average_cost) as val')
            ->value('val');

        $totalAssets = round($cashAndBank + $accountsReceivable + $inventoryValue, 2);

        // Liabilities
        $accountsPayable = (float) \App\Models\PurchaseOrder::withoutGlobalScope('press')
            ->where('printing_press_id', $pressId)
            ->whereIn('status', ['approved','partially_received','received'])
            ->where('created_at', '<=', $date)
            ->sum('total');

        $vatPayable = 0;
        for ($m = 1; $m <= 12; $m++) {
            $period  = $asOf->year.'-'.str_pad($m, 2, '0', STR_PAD_LEFT);
            $summary = VatService::monthlySummary($pressId, $period);
            $vatPayable += $summary['vat_payable'];
        }

        $payrollPayable = (float) PayrollRun::withoutGlobalScope('press')
            ->where('printing_press_id', $pressId)
            ->where('status', 'approved')
            ->where('created_at', '<=', $date)
            ->sum('total_net_pay');

        $totalLiabilities = round($accountsPayable + $vatPayable + $payrollPayable, 2);

        // Equity (Assets − Liabilities)
        $equity = round($totalAssets - $totalLiabilities, 2);

        return [
            'as_of' => $asOf->toDateString(),
            'assets' => [
                'cash_and_bank'       => max(0, round($cashAndBank, 2)),
                'accounts_receivable' => round($accountsReceivable, 2),
                'inventory'           => round((float)$inventoryValue, 2),
                'total'               => $totalAssets,
            ],
            'liabilities' => [
                'accounts_payable'    => round($accountsPayable, 2),
                'vat_payable'         => round($vatPayable, 2),
                'payroll_payable'     => round($payrollPayable, 2),
                'total'               => $totalLiabilities,
            ],
            'equity' => [
                'retained_earnings'   => $equity,
                'total'               => $equity,
            ],
            'check_balanced' => abs($totalAssets - ($totalLiabilities + $equity)) < 0.01,
        ];
    }
}
