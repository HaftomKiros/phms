<x-filament-panels::page>
<style>
.pc-wrap{max-width:720px;font-family:ui-sans-serif,system-ui,sans-serif}
.pc-grid{display:grid;grid-template-columns:1fr 1fr;gap:1rem;margin-bottom:1.5rem}
@media(max-width:600px){.pc-grid{grid-template-columns:1fr}}
.pc-field label{display:block;font-size:.76rem;font-weight:600;color:#374151;margin-bottom:.25rem}
.pc-field input{width:100%;height:38px;border:1.5px solid #e2e8f0;border-radius:8px;padding:0 .75rem;font-size:.86rem;color:#1e293b;background:#f8fafc}
.pc-btn{background:linear-gradient(135deg,#0ea5e9,#0284c7);color:#fff;border:none;border-radius:8px;padding:.5rem 1.5rem;font-weight:700;font-size:.86rem;cursor:pointer;margin-bottom:1.5rem}
.pc-result{background:#fff;border:1px solid #e2e8f0;border-radius:14px;padding:1.25rem}
.pc-result h3{font-size:.88rem;font-weight:700;color:#0f172a;margin:0 0 .75rem}
.pc-row{display:flex;justify-content:space-between;padding:.35rem 0;font-size:.82rem;border-bottom:1px solid #f8fafc}
.pc-row.total{font-weight:800;color:#0f172a;padding-top:.5rem;border-top:2px solid #e2e8f0;border-bottom:none;font-size:.88rem}
.pc-row.deduct{color:#ef4444}
.pc-row.net{color:#10b981;font-size:.95rem;font-weight:800}
.pc-note{font-size:.72rem;color:#94a3b8;margin-top:1rem;line-height:1.6}
.pc-bands{background:#f0f9ff;border:1px solid #bae6fd;border-radius:10px;padding:1rem;margin-top:1rem}
.pc-bands h4{font-size:.78rem;font-weight:700;color:#0369a1;margin:0 0 .5rem}
.pc-band{display:grid;grid-template-columns:2fr 1fr 1fr;gap:.5rem;font-size:.74rem;padding:.2rem 0;border-bottom:1px solid #dbeafe;color:#374151}
.pc-band.active{font-weight:700;color:#0ea5e9;background:#eff6ff;padding:.2rem .4rem;border-radius:4px}
.pc-band-head{font-weight:700;color:#0369a1;border-bottom:2px solid #bae6fd}
</style>

<div class="pc-wrap">
<p style="font-size:.82rem;color:#64748b;margin-bottom:1.25rem">
    Ethiopian employment income tax calculator — using official ERCA tax bands (private sector).
    Pension: Employee 7% + Employer 11% of basic salary.
</p>

<div class="pc-grid">
    <div class="pc-field"><label>Basic Salary (ETB)</label><input type="number" wire:model.live="basicSalary" min="0" /></div>
    <div class="pc-field"><label>Transport Allowance (ETB)</label><input type="number" wire:model.live="transportAllowance" min="0" /></div>
    <div class="pc-field"><label>Housing Allowance (ETB)</label><input type="number" wire:model.live="housingAllowance" min="0" /></div>
    <div class="pc-field"><label>Other Allowance (ETB)</label><input type="number" wire:model.live="otherAllowance" min="0" /></div>
    <div class="pc-field"><label>Overtime Pay (ETB)</label><input type="number" wire:model.live="overtime" min="0" /></div>
    <div class="pc-field"><label>Bonus (ETB)</label><input type="number" wire:model.live="bonus" min="0" /></div>
</div>

<button class="pc-btn" wire:click="calculate">Calculate</button>

@if($this->result)
@php $r = $this->result @endphp
<div class="pc-result">
    <h3>Payroll Calculation Result</h3>
    <div class="pc-row"><span>Basic Salary</span><span>{{ number_format($r['basic_salary'],2) }} ETB</span></div>
    <div class="pc-row"><span>Transport Allowance</span><span>{{ number_format($r['transport_allowance'],2) }} ETB</span></div>
    <div class="pc-row"><span>Housing Allowance</span><span>{{ number_format($r['housing_allowance'],2) }} ETB</span></div>
    <div class="pc-row"><span>Other Allowance</span><span>{{ number_format($r['other_allowance'],2) }} ETB</span></div>
    @if($r['overtime_pay']>0)<div class="pc-row"><span>Overtime Pay</span><span>{{ number_format($r['overtime_pay'],2) }} ETB</span></div>@endif
    @if($r['bonus']>0)<div class="pc-row"><span>Bonus</span><span>{{ number_format($r['bonus'],2) }} ETB</span></div>@endif
    <div class="pc-row total"><span>Gross Salary</span><span>{{ number_format($r['gross_salary'],2) }} ETB</span></div>

    <div class="pc-row" style="margin-top:.75rem;color:#64748b;font-size:.78rem"><span>Taxable Income (after ETB 2,200 transport exemption)</span><span>{{ number_format($r['taxable_income'],2) }} ETB</span></div>

    <div class="pc-row deduct"><span>(-) Income Tax (ERCA)</span><span>{{ number_format($r['income_tax'],2) }} ETB</span></div>
    <div class="pc-row deduct"><span>(-) Employee Pension (7%)</span><span>{{ number_format($r['employee_pension'],2) }} ETB</span></div>
    <div class="pc-row" style="color:#64748b;font-size:.78rem"><span>Employer Pension (11%) — company cost</span><span>{{ number_format($r['employer_pension'],2) }} ETB</span></div>

    <div class="pc-row net"><span>NET PAY (Employee receives)</span><span>{{ number_format($r['net_pay'],2) }} ETB</span></div>

    <div class="pc-note">
        ⚠ Total cost to company = Gross + Employer Pension =
        <strong>{{ number_format($r['gross_salary'] + $r['employer_pension'],2) }} ETB</strong><br>
        Income tax and employee pension are deducted from employee's salary.<br>
        Employer pension is an additional cost paid by the company to PSERA.
    </div>
</div>

{{-- Tax band reference --}}
<div class="pc-bands">
    <h4>Ethiopian Income Tax Bands Reference</h4>
    <div class="pc-band pc-band-head"><span>Income Range (ETB)</span><span>Tax Rate</span><span>Deductible</span></div>
    @foreach(\App\Services\PayrollService::DEFAULT_BANDS as [$from,$to,$rate,$ded])
    @php $active = $r['taxable_income'] >= $from && ($to===null || $r['taxable_income'] <= $to) @endphp
    <div class="pc-band {{ $active ? 'active' : '' }}">
        <span>{{ number_format($from) }} – {{ $to ? number_format($to) : '∞' }}</span>
        <span>{{ $rate }}%</span>
        <span>{{ number_format($ded,2) }}</span>
    </div>
    @endforeach
</div>
@endif
</div>
</x-filament-panels::page>
