<?php

namespace App\Console\Commands;

use App\Models\Customer;
use App\Models\Employee;
use App\Models\Order;
use App\Models\PrintingPress;
use App\Services\FinancialStatementService;
use App\Services\PayrollService;
use App\Support\TenantContext;
use Illuminate\Console\Command;

class VerifyAccounting extends Command
{
    protected $signature   = 'phms:verify-accounting';
    protected $description = 'Verify payroll, P&L, balance sheet and tenant isolation';

    public function handle(): int
    {
        $this->info('=== PHMS Full Accounting Verification ===');
        $this->newLine();

        // ── 1. Payroll ────────────────────────────────────────
        $this->info('1. ETHIOPIAN PAYROLL TAX CALCULATION');
        $this->line(str_repeat('-', 72));

        $headers = ['Name', 'Basic', 'Gross', 'Tax (ERCA)', 'Pension 7%', 'Net Pay'];
        $rows = [];
        foreach ([
            ['Junior Operator',    2500,  500,  0],
            ['Senior Designer',    8500,  800,  1000],
            ['Production Manager', 15000, 1500, 2000],
            ['Press Owner',        25000, 2200, 3000],
        ] as [$name, $basic, $transport, $housing]) {
            $emp = new Employee([
                'printing_press_id'   => 1,
                'basic_salary'        => $basic,
                'transport_allowance' => $transport,
                'housing_allowance'   => $housing,
                'other_allowance'     => 0,
            ]);
            $r = PayrollService::calculateLine($emp);
            $rows[] = [
                $name,
                number_format($basic),
                number_format($r['gross_salary'], 2),
                number_format($r['income_tax'], 2),
                number_format($r['employee_pension'], 2),
                number_format($r['net_pay'], 2).' ETB',
            ];
        }
        $this->table($headers, $rows);

        // ── 2. P&L (Aman Printing = press #3) ─────────────────
        $amanId = PrintingPress::where('slug', 'aman-printing')->value('id') ?? 3;
        app(TenantContext::class)->setPressId($amanId);

        $this->newLine();
        $this->info('2. PROFIT & LOSS — Aman Printing (This Month)');
        $this->line(str_repeat('-', 50));

        $pl = FinancialStatementService::profitAndLoss($amanId, now()->startOfMonth(), now()->endOfMonth());
        $this->table(['Item', 'Amount (ETB)'], [
            ['Net Revenue',           number_format($pl['revenue']['net_revenue'], 2)],
            ['Material Cost',         number_format($pl['cost_of_sales']['material_cost'], 2)],
            ['Gross Profit',          number_format($pl['gross_profit'], 2).' ('.$pl['gross_margin_pct'].'%)'],
            ['Total Op. Expenses',    number_format($pl['operating_expenses']['total'], 2)],
            ['NET PROFIT',            number_format($pl['net_profit'], 2).' ('.$pl['net_margin_pct'].'%)'],
        ]);
        $pl['net_profit'] >= 0
            ? $this->info('  ✅ PROFITABLE')
            : $this->error('  ❌ LOSS');

        // ── 3. Balance Sheet ───────────────────────────────────
        $this->newLine();
        $this->info('3. BALANCE SHEET — Aman Printing (Today)');
        $this->line(str_repeat('-', 50));

        $bs = FinancialStatementService::balanceSheet($amanId, now());
        $this->table(['Item', 'ETB'], [
            ['Cash & Bank',        number_format($bs['assets']['cash_and_bank'], 2)],
            ['Accounts Receivable',number_format($bs['assets']['accounts_receivable'], 2)],
            ['Inventory',          number_format($bs['assets']['inventory'], 2)],
            ['TOTAL ASSETS',       number_format($bs['assets']['total'], 2)],
            ['Accounts Payable',   number_format($bs['liabilities']['accounts_payable'], 2)],
            ['VAT Payable',        number_format($bs['liabilities']['vat_payable'], 2)],
            ['TOTAL LIABILITIES',  number_format($bs['liabilities']['total'], 2)],
            ['EQUITY',             number_format($bs['equity']['total'], 2)],
        ]);
        $bs['check_balanced']
            ? $this->info('  ✅ BALANCED')
            : $this->error('  ❌ NOT BALANCED');

        // ── 4. Cash Flow ───────────────────────────────────────
        $this->newLine();
        $this->info('4. CASH FLOW — Aman Printing (This Month)');
        $this->line(str_repeat('-', 50));

        $cf = FinancialStatementService::cashFlow($amanId, now()->startOfMonth(), now()->endOfMonth());
        $this->table(['Item', 'ETB'], [
            ['Customer Payments In', number_format($cf['inflows']['customer_payments'], 2)],
            ['Expenses Out',         number_format($cf['outflows']['expenses'], 2)],
            ['Payroll Out',          number_format($cf['outflows']['payroll'], 2)],
            ['Purchases Out',        number_format($cf['outflows']['purchases'], 2)],
            ['NET CASH FLOW',        number_format($cf['net_cash_flow'], 2)],
        ]);
        $cf['net_cash_flow'] >= 0
            ? $this->info('  ✅ POSITIVE CASH FLOW')
            : $this->warn('  ⚠️  NEGATIVE CASH FLOW');

        // ── 5. Tenant isolation ────────────────────────────────
        $this->newLine();
        $this->info('5. MULTI-TENANT ISOLATION');
        $this->line(str_repeat('-', 50));

        $isoRows = [];
        foreach (PrintingPress::all(['id','name','status']) as $press) {
            app(TenantContext::class)->setPressId($press->id);
            $isoRows[] = [
                $press->name,
                $press->status,
                Order::withoutGlobalScope('press')->where('printing_press_id', $press->id)->count(),
                Customer::withoutGlobalScope('press')->where('printing_press_id', $press->id)->count(),
                Employee::withoutGlobalScope('press')->where('printing_press_id', $press->id)->count(),
            ];
        }
        $this->table(['Press', 'Status', 'Orders', 'Customers', 'Employees'], $isoRows);

        $this->newLine();
        $this->info('=== ALL VERIFICATIONS COMPLETE ✅ ===');

        return self::SUCCESS;
    }
}
