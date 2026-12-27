<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Employee;
use App\Models\PayrollRun;
use App\Services\FinancialStatementService;
use App\Services\PayrollService;
use App\Services\VatService;
use App\Support\TenantContext;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class AccountingApiController
{
    // ── Employees ─────────────────────────────────────────────────────────

    public function employees()
    {
        abort_unless(auth()->user()->can('finance.view'), 403);
        return response()->json([
            'data' => Employee::withoutGlobalScope('press')
                ->where('printing_press_id', TenantContext::id())
                ->where('active', true)
                ->orderBy('full_name')
                ->get(),
        ]);
    }

    public function storeEmployee(Request $request)
    {
        abort_unless(auth()->user()->can('staff.manage'), 403);
        $data = $request->validate([
            'full_name'           => ['required', 'string', 'max:255'],
            'position'            => ['nullable', 'string'],
            'department'          => ['nullable', 'string'],
            'employment_type'     => ['nullable', 'in:permanent,contract,part_time'],
            'basic_salary'        => ['required', 'numeric', 'min:0'],
            'transport_allowance' => ['nullable', 'numeric', 'min:0'],
            'housing_allowance'   => ['nullable', 'numeric', 'min:0'],
            'other_allowance'     => ['nullable', 'numeric', 'min:0'],
            'tin_number'          => ['nullable', 'string'],
            'pension_number'      => ['nullable', 'string'],
            'bank_name'           => ['nullable', 'string'],
            'bank_account'        => ['nullable', 'string'],
            'joined_date'         => ['nullable', 'date'],
        ]);
        $employee = Employee::create($data + ['active' => true]);
        return response()->json(['data' => $employee], 201);
    }

    // ── Payroll ───────────────────────────────────────────────────────────

    public function payrollRuns()
    {
        abort_unless(auth()->user()->can('finance.view'), 403);
        return response()->json([
            'data' => PayrollRun::withoutGlobalScope('press')
                ->where('printing_press_id', TenantContext::id())
                ->with('lines.employee:id,full_name,position')
                ->orderByDesc('period_month')
                ->get(),
        ]);
    }

    public function generatePayroll(Request $request)
    {
        abort_unless(auth()->user()->can('finance.view'), 403);
        $data = $request->validate([
            'period_month' => ['required', 'regex:/^\d{4}-\d{2}$/'],
        ]);
        $run = PayrollService::generateRun(TenantContext::id(), $data['period_month']);
        return response()->json(['data' => $run->load('lines.employee:id,full_name,position')], 201);
    }

    public function approvePayroll(PayrollRun $run)
    {
        abort_unless(auth()->user()->can('finance.view'), 403);
        abort_unless($run->printing_press_id === TenantContext::id(), 404);
        PayrollService::approve($run);
        return response()->json(['data' => $run->fresh()]);
    }

    public function markPaid(PayrollRun $run)
    {
        abort_unless(auth()->user()->can('finance.view'), 403);
        abort_unless($run->printing_press_id === TenantContext::id(), 404);
        PayrollService::markPaid($run);
        return response()->json(['data' => $run->fresh()]);
    }

    public function payrollLines(PayrollRun $run)
    {
        abort_unless(auth()->user()->can('finance.view'), 403);
        abort_unless($run->printing_press_id === TenantContext::id(), 404);
        return response()->json(['data' => $run->load('lines.employee:id,full_name,position,basic_salary')]);
    }

    public function taxCalculator(Request $request)
    {
        $data = $request->validate([
            'basic_salary'        => ['required', 'numeric', 'min:0'],
            'transport_allowance' => ['nullable', 'numeric', 'min:0'],
            'housing_allowance'   => ['nullable', 'numeric', 'min:0'],
            'other_allowance'     => ['nullable', 'numeric', 'min:0'],
            'overtime'            => ['nullable', 'numeric', 'min:0'],
            'bonus'               => ['nullable', 'numeric', 'min:0'],
        ]);

        $pressId = TenantContext::id() ?? 1;
        $emp = new Employee([
            'printing_press_id'   => $pressId,
            'basic_salary'        => $data['basic_salary'],
            'transport_allowance' => $data['transport_allowance'] ?? 0,
            'housing_allowance'   => $data['housing_allowance'] ?? 0,
            'other_allowance'     => $data['other_allowance'] ?? 0,
        ]);

        $result = PayrollService::calculateLine(
            $emp,
            (float) ($data['overtime'] ?? 0),
            (float) ($data['bonus'] ?? 0)
        );

        return response()->json([
            'data'          => $result,
            'tax_bands'     => PayrollService::DEFAULT_BANDS,
            'pension_rates' => [
                'employee' => PayrollService::EMPLOYEE_PENSION_RATE,
                'employer' => PayrollService::EMPLOYER_PENSION_RATE,
            ],
        ]);
    }

    // ── Financial Statements ──────────────────────────────────────────────

    public function profitAndLoss(Request $request)
    {
        abort_unless(auth()->user()->can('finance.view'), 403);
        $data = $request->validate([
            'from' => ['nullable', 'date'],
            'to'   => ['nullable', 'date'],
        ]);
        $from = Carbon::parse($data['from'] ?? now()->startOfMonth());
        $to   = Carbon::parse($data['to']   ?? now()->endOfDay());

        return response()->json([
            'data' => FinancialStatementService::profitAndLoss(TenantContext::id(), $from, $to),
        ]);
    }

    public function balanceSheet(Request $request)
    {
        abort_unless(auth()->user()->can('finance.view'), 403);
        $asOf = Carbon::parse($request->get('as_of', now()->toDateString()));

        return response()->json([
            'data' => FinancialStatementService::balanceSheet(TenantContext::id(), $asOf),
        ]);
    }

    public function cashFlow(Request $request)
    {
        abort_unless(auth()->user()->can('finance.view'), 403);
        $data = $request->validate([
            'from' => ['nullable', 'date'],
            'to'   => ['nullable', 'date'],
        ]);
        $from = Carbon::parse($data['from'] ?? now()->startOfMonth());
        $to   = Carbon::parse($data['to']   ?? now()->endOfDay());

        return response()->json([
            'data' => FinancialStatementService::cashFlow(TenantContext::id(), $from, $to),
        ]);
    }

    public function vatReport(Request $request)
    {
        abort_unless(auth()->user()->can('finance.view'), 403);
        $year = (int) $request->get('year', now()->year);

        return response()->json([
            'data' => VatService::annualSummary(TenantContext::id(), $year),
        ]);
    }
}
