<?php

namespace App\Services;

use App\Models\Employee;
use App\Models\IncomeTaxBand;
use App\Models\PayrollLine;
use App\Models\PayrollRun;
use App\Support\TenantContext;
use Illuminate\Support\Facades\DB;

/**
 * Ethiopian Payroll Engine
 *
 * Ethiopian Income Tax (Employment Income):
 *   0       – 600       → 0%
 *   601     – 1,650     → 10%  deductible 60
 *   1,651   – 3,200     → 15%  deductible 142.50
 *   3,201   – 5,250     → 20%  deductible 302.50
 *   5,251   – 7,800     → 25%  deductible 565.00
 *   7,801   – 10,900    → 30%  deductible 955.00
 *   10,901+ →           → 35%  deductible 1,500.00
 *
 * Pension (private sector):
 *   Employee: 7% of basic salary
 *   Employer: 11% of basic salary
 */
class PayrollService
{
    /** Default Ethiopian tax bands (private sector, ETB) */
    public const DEFAULT_BANDS = [
        [0,       600,    0,    0],
        [601,     1650,   10,   60],
        [1651,    3200,   15,   142.50],
        [3201,    5250,   20,   302.50],
        [5251,    7800,   25,   565.00],
        [7801,    10900,  30,   955.00],
        [10901,   null,   35,   1500.00],
    ];

    public const EMPLOYEE_PENSION_RATE = 7.0;  // %
    public const EMPLOYER_PENSION_RATE = 11.0; // %

    /**
     * Calculate tax for a gross taxable income using stored bands
     * (or default Ethiopian bands if none configured).
     */
    public static function calculateIncomeTax(float $taxableIncome, int $pressId): float
    {
        $bands = IncomeTaxBand::withoutGlobalScope('press')
            ->where('printing_press_id', $pressId)
            ->orderBy('sort_order')
            ->get();

        if ($bands->isEmpty()) {
            // Use built-in Ethiopian bands
            foreach (self::DEFAULT_BANDS as [$from, $to, $rate, $deductible]) {
                if ($taxableIncome >= $from && ($to === null || $taxableIncome <= $to)) {
                    return max(0, round(($taxableIncome * $rate / 100) - $deductible, 2));
                }
            }
            return 0;
        }

        foreach ($bands as $band) {
            if ($taxableIncome >= $band->from_amount
                && ($band->to_amount === null || $taxableIncome <= $band->to_amount)) {
                return max(0, round(($taxableIncome * $band->rate_percent / 100) - $band->deductible_amount, 2));
            }
        }
        return 0;
    }

    /**
     * Calculate one employee's payroll line.
     */
    public static function calculateLine(Employee $employee, float $overtime = 0, float $bonus = 0, float $otherDeductions = 0): array
    {
        $pressId = (int) $employee->printing_press_id;

        $basic     = (float) $employee->basic_salary;
        $transport = (float) $employee->transport_allowance;
        $housing   = (float) $employee->housing_allowance;
        $other     = (float) $employee->other_allowance;

        $grossSalary    = $basic + $transport + $housing + $other + $overtime + $bonus;

        // Taxable income = gross − transport allowance (transport is not taxable up to ETB 2,200)
        $taxFreeTransport = min($transport, 2200);
        $taxableIncome    = max(0, $grossSalary - $taxFreeTransport);

        $incomeTax        = self::calculateIncomeTax($taxableIncome, $pressId);
        $employeePension  = round($basic * self::EMPLOYEE_PENSION_RATE / 100, 2);
        $employerPension  = round($basic * self::EMPLOYER_PENSION_RATE / 100, 2);

        $totalDeductions = $incomeTax + $employeePension + $otherDeductions;
        $netPay          = max(0, round($grossSalary - $totalDeductions, 2));

        return [
            'employee_id'        => $employee->id,
            'basic_salary'       => $basic,
            'transport_allowance'=> $transport,
            'housing_allowance'  => $housing,
            'other_allowance'    => $other,
            'overtime_pay'       => $overtime,
            'bonus'              => $bonus,
            'gross_salary'       => round($grossSalary, 2),
            'taxable_income'     => round($taxableIncome, 2),
            'income_tax'         => $incomeTax,
            'employee_pension'   => $employeePension,
            'employer_pension'   => $employerPension,
            'other_deductions'   => $otherDeductions,
            'net_pay'            => $netPay,
        ];
    }

    /**
     * Generate a full payroll run for all active employees of a press.
     */
    public static function generateRun(int $pressId, string $periodMonth): PayrollRun
    {
        return DB::transaction(function () use ($pressId, $periodMonth) {
            // Delete any existing draft for this period
            PayrollRun::withoutGlobalScope('press')
                ->where('printing_press_id', $pressId)
                ->where('period_month', $periodMonth)
                ->where('status', 'draft')
                ->delete();

            $run = PayrollRun::create([
                'printing_press_id' => $pressId,
                'period_month'      => $periodMonth,
                'status'            => 'draft',
            ]);

            $employees = Employee::withoutGlobalScope('press')
                ->where('printing_press_id', $pressId)
                ->where('active', true)
                ->get();

            $totals = [
                'total_gross'            => 0,
                'total_income_tax'       => 0,
                'total_employee_pension' => 0,
                'total_employer_pension' => 0,
                'total_net_pay'          => 0,
            ];

            foreach ($employees as $employee) {
                $line = self::calculateLine($employee);
                PayrollLine::create(array_merge($line, ['payroll_run_id' => $run->id]));

                $totals['total_gross']            += $line['gross_salary'];
                $totals['total_income_tax']       += $line['income_tax'];
                $totals['total_employee_pension'] += $line['employee_pension'];
                $totals['total_employer_pension'] += $line['employer_pension'];
                $totals['total_net_pay']          += $line['net_pay'];
            }

            $run->update($totals);
            return $run->fresh('lines.employee');
        });
    }

    /** Approve and mark a payroll run as paid. */
    public static function approve(PayrollRun $run): void
    {
        $run->update([
            'status'      => 'approved',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);
    }

    public static function markPaid(PayrollRun $run): void
    {
        $run->update(['status' => 'paid', 'paid_at' => now()]);
    }
}
