<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\TaxpayerProfile;
use App\Models\TaxReturn;
use App\Models\WithholdingTaxRate;
use App\Services\EthiopianTaxService;
use App\Support\TenantContext;
use Illuminate\Http\Request;

class EthiopianTaxApiController
{
    private function pid(): int { return TenantContext::id(); }
    private function guard(): void { abort_unless(auth()->user()->can('finance.view'), 403); }

    // ── Taxpayer Profile ───────────────────────────────────────────────

    public function profile()
    {
        $this->guard();
        return response()->json(['data' => EthiopianTaxService::ensureProfile($this->pid())]);
    }

    public function updateProfile(Request $request)
    {
        $this->guard();
        $data = $request->validate([
            'tin'                      => ['nullable','string','max:30'],
            'vat_registration_number'  => ['nullable','string','max:40'],
            'vat_registered'           => ['boolean'],
            'vat_registration_date'    => ['nullable','date'],
            'taxpayer_category'        => ['nullable','in:A,B,C'],
            'vat_threshold'            => ['nullable','numeric','min:0'],
            'tax_jurisdiction'         => ['nullable','string'],
            'business_type'            => ['nullable','string'],
            'sector'                   => ['nullable','string'],
            'vat_inclusive_prices'     => ['boolean'],
            'fiscal_year_end'          => ['nullable','string','max:5'],
        ]);
        $profile = EthiopianTaxService::ensureProfile($this->pid());
        $profile->update($data);
        return response()->json(['data' => $profile->fresh()]);
    }

    // ── VAT ───────────────────────────────────────────────────────────

    public function vatReturn(string $period)
    {
        $this->guard();
        return response()->json(['data' => EthiopianTaxService::vatReturn($this->pid(), $period)]);
    }

    // ── WHT ───────────────────────────────────────────────────────────

    public function whtRates()
    {
        $this->guard();
        $pid = $this->pid();
        EthiopianTaxService::seedDefaultRates($pid);
        return response()->json(['data' => WithholdingTaxRate::withoutGlobalScope('press')
            ->where('printing_press_id', $pid)->where('active', true)->get()]);
    }

    public function whtSummary(string $period)
    {
        $this->guard();
        return response()->json(['data' => EthiopianTaxService::whtSummary($this->pid(), $period)]);
    }

    public function whtCalculator(Request $request)
    {
        $data = $request->validate([
            'gross_amount' => ['required','numeric','min:0'],
            'type'         => ['required','string'],
        ]);
        return response()->json(['data' => EthiopianTaxService::calculateWHT($this->pid(), (float)$data['gross_amount'], $data['type'])]);
    }

    public function recordWHT(Request $request)
    {
        $this->guard();
        $data = $request->validate([
            'type'              => ['required','string'],
            'gross_amount'      => ['required','numeric','min:0'],
            'direction'         => ['required','in:withheld,suffered'],
            'counterparty_name' => ['required','string'],
            'counterparty_tin'  => ['nullable','string'],
            'transaction_date'  => ['required','date'],
            'reference'         => ['nullable','string'],
        ]);
        $txn = EthiopianTaxService::recordWHT(
            $this->pid(), $data['type'], (float)$data['gross_amount'],
            $data['direction'], $data['counterparty_name'], $data['counterparty_tin'] ?? null,
            $data['transaction_date'], $data['reference'] ?? null
        );
        return $txn
            ? response()->json(['data' => $txn], 201)
            : response()->json(['message' => 'WHT not applicable for this amount/type.'], 422);
    }

    // ── Business Income Tax ───────────────────────────────────────────

    public function businessIncomeTax(string $year)
    {
        $this->guard();
        // year format: 2024 → converted to 2024/2025
        $taxYear = strlen($year) === 4 ? $year.'/'.($year+1) : $year;
        return response()->json(['data' => EthiopianTaxService::calculateBIT($this->pid(), $taxYear)]);
    }

    // ── Tax Calendar ──────────────────────────────────────────────────

    public function taxCalendar(int $year)
    {
        $this->guard();
        return response()->json(['data' => EthiopianTaxService::taxCalendar($this->pid(), $year)]);
    }

    // ── Tax Returns ───────────────────────────────────────────────────

    public function taxReturns()
    {
        $this->guard();
        return response()->json(['data' => TaxReturn::withoutGlobalScope('press')
            ->where('printing_press_id', $this->pid())
            ->orderByDesc('period')->get()]);
    }

    public function createVatReturn(string $period)
    {
        $this->guard();
        return response()->json(['data' => EthiopianTaxService::createVatReturn($this->pid(), $period)], 201);
    }

    public function createPayrollReturn(string $period)
    {
        $this->guard();
        return response()->json(['data' => EthiopianTaxService::createPayrollTaxReturn($this->pid(), $period)], 201);
    }

    public function markFiled(TaxReturn $taxReturn)
    {
        $this->guard();
        abort_unless($taxReturn->printing_press_id === $this->pid(), 404);
        $taxReturn->update(['status' => 'filed', 'filed_date' => now()->toDateString()]);
        return response()->json(['data' => $taxReturn->fresh()]);
    }

    public function markPaidReturn(Request $request, TaxReturn $taxReturn)
    {
        $this->guard();
        abort_unless($taxReturn->printing_press_id === $this->pid(), 404);
        $data = $request->validate([
            'amount_paid'    => ['required','numeric','min:0'],
            'bank_reference' => ['nullable','string'],
            'erca_reference' => ['nullable','string'],
        ]);
        $taxReturn->update([
            'status'          => 'paid',
            'amount_paid'     => $data['amount_paid'],
            'paid_date'       => now()->toDateString(),
            'bank_reference'  => $data['bank_reference'] ?? null,
            'erca_reference'  => $data['erca_reference'] ?? null,
        ]);
        return response()->json(['data' => $taxReturn->fresh()]);
    }

    // ── TOT Calculator ────────────────────────────────────────────────

    public function totCalculator(Request $request)
    {
        $data = $request->validate([
            'revenue'   => ['required','numeric','min:0'],
            'is_goods'  => ['boolean'],
        ]);
        return response()->json(['data' => EthiopianTaxService::calculateTOT(
            (float)$data['revenue'], (bool)($data['is_goods'] ?? false)
        )]);
    }
}
