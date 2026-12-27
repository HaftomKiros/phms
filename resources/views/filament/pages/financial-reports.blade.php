<x-filament-panels::page>
<style>
.fr-wrap{font-family:ui-sans-serif,system-ui,sans-serif;max-width:900px}
.fr-tabs{display:flex;gap:.5rem;flex-wrap:wrap;margin-bottom:1.5rem}
.fr-tab{padding:.45rem 1.1rem;border-radius:8px;font-size:.82rem;font-weight:600;cursor:pointer;border:1.5px solid #e2e8f0;background:#f8fafc;color:#374151;transition:all .15s}
.fr-tab.active{background:#0ea5e9;border-color:#0ea5e9;color:#fff}
.fr-filters{display:flex;gap:.75rem;flex-wrap:wrap;margin-bottom:1.5rem;align-items:flex-end}
.fr-filters label{font-size:.75rem;font-weight:600;color:#374151;display:block;margin-bottom:.25rem}
.fr-filters input,.fr-filters select{height:36px;border:1.5px solid #e2e8f0;border-radius:7px;padding:0 .6rem;font-size:.82rem;color:#1e293b;background:#f8fafc}
.fr-btn{background:#0ea5e9;color:#fff;border:none;border-radius:8px;padding:.5rem 1.25rem;font-weight:700;font-size:.82rem;cursor:pointer}
.fr-section{background:#fff;border:1px solid #e2e8f0;border-radius:12px;padding:1.25rem;margin-bottom:1rem}
.fr-section h3{font-size:.88rem;font-weight:700;color:#0f172a;margin:0 0 .75rem;padding-bottom:.5rem;border-bottom:1px solid #f1f5f9}
.fr-row{display:flex;justify-content:space-between;padding:.35rem 0;font-size:.82rem;color:#374151;border-bottom:1px solid #f8fafc}
.fr-row:last-child{border-bottom:none}
.fr-row.total{font-weight:700;color:#0f172a;padding-top:.5rem;border-top:2px solid #e2e8f0;border-bottom:none}
.fr-row.profit{color:#10b981;font-weight:800;font-size:.9rem}
.fr-row.loss{color:#ef4444;font-weight:800;font-size:.9rem}
.fr-row.sub{padding-left:1.25rem;color:#64748b;font-size:.79rem}
.fr-badge{display:inline-block;padding:.15rem .55rem;border-radius:999px;font-size:.72rem;font-weight:700}
.fr-badge.green{background:#dcfce7;color:#15803d}
.fr-badge.red{background:#fee2e2;color:#b91c1c}
.fr-badge.blue{background:#dbeafe;color:#1d4ed8}
.fr-grid2{display:grid;grid-template-columns:1fr 1fr;gap:1rem}
@media(max-width:640px){.fr-grid2{grid-template-columns:1fr}}
.fr-kpi{background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;padding:.85rem 1rem;text-align:center}
.fr-kpi-num{font-size:1.3rem;font-weight:800;color:#0f172a}
.fr-kpi-lbl{font-size:.72rem;color:#64748b;margin-top:.2rem}
.fr-vat-row{display:grid;grid-template-columns:1fr 1fr 1fr 1fr;gap:.5rem;padding:.35rem 0;font-size:.79rem;border-bottom:1px solid #f8fafc}
.fr-vat-head{font-weight:700;color:#374151;border-bottom:2px solid #e2e8f0}
</style>

<div class="fr-wrap">

{{-- Tab switcher --}}
<div class="fr-tabs">
    @foreach(['pl'=>'📈 Profit & Loss','bs'=>'🏦 Balance Sheet','cf'=>'💸 Cash Flow','vat'=>'🧾 VAT Report'] as $key=>$label)
        <button wire:click="switchReportType('{{ $key }}')"
                wire:loading.attr="disabled"
                wire:target="switchReportType('{{ $key }}')"
                class="fr-tab {{ $this->reportType===$key ? 'active' : '' }}">
            {{ $label }}
            <span wire:loading wire:target="switchReportType('{{ $key }}')" style="margin-left:.3rem;opacity:.6">⟳</span>
        </button>
    @endforeach
</div>

{{-- Filters --}}
<div class="fr-filters">
    @if(in_array($this->reportType, ['pl','cf']))
        <div>
            <label>From</label>
            <input type="date" wire:model="fromDate" />
        </div>
        <div>
            <label>To</label>
            <input type="date" wire:model="toDate" />
        </div>
    @elseif($this->reportType==='bs')
        <div>
            <label>As of Date</label>
            <input type="date" wire:model="asOfDate" />
        </div>
    @elseif($this->reportType==='vat')
        <div>
            <label>Year</label>
            <select wire:model="vatYear">
                @for($y=now()->year; $y>=now()->year-3; $y--)
                    <option value="{{ $y }}">{{ $y }}</option>
                @endfor
            </select>
        </div>
    @endif
    <button class="fr-btn" wire:click="generateReport">Generate</button>
</div>

@if(!$this->reportData)
    <div style="text-align:center;color:#94a3b8;padding:3rem">No data — select a press and generate the report.</div>
@elseif($this->reportType==='pl')
    @php $d = $this->reportData @endphp
    <p style="font-size:.78rem;color:#94a3b8;margin-bottom:1rem">Period: {{ $d['period']['from'] }} → {{ $d['period']['to'] }}</p>

    {{-- KPI row --}}
    <div class="fr-grid2" style="margin-bottom:1rem">
        <div class="fr-kpi"><div class="fr-kpi-num">{{ number_format($d['revenue']['net_revenue'],2) }} ETB</div><div class="fr-kpi-lbl">Net Revenue</div></div>
        <div class="fr-kpi"><div class="fr-kpi-num">{{ number_format($d['gross_profit'],2) }} ETB</div><div class="fr-kpi-lbl">Gross Profit ({{ $d['gross_margin_pct'] }}%)</div></div>
        <div class="fr-kpi" style="border-color:{{ $d['net_profit']>=0 ? '#bbf7d0' : '#fecaca' }}">
            <div class="fr-kpi-num" style="color:{{ $d['net_profit']>=0 ? '#15803d' : '#b91c1c' }}">{{ number_format($d['net_profit'],2) }} ETB</div>
            <div class="fr-kpi-lbl">Net Profit ({{ $d['net_margin_pct'] }}%)</div></div>
        <div class="fr-kpi"><div class="fr-kpi-num">{{ number_format($d['operating_expenses']['total'],2) }} ETB</div><div class="fr-kpi-lbl">Total Operating Expenses</div></div>
    </div>

    <div class="fr-section">
        <h3>Revenue</h3>
        <div class="fr-row"><span>Gross Revenue</span><span>{{ number_format($d['revenue']['gross_revenue'],2) }} ETB</span></div>
        <div class="fr-row sub"><span>Less: Discounts</span><span>({{ number_format($d['revenue']['discounts'],2) }}) ETB</span></div>
        <div class="fr-row total"><span>Net Revenue</span><span>{{ number_format($d['revenue']['net_revenue'],2) }} ETB</span></div>
    </div>

    <div class="fr-section">
        <h3>Cost of Sales</h3>
        <div class="fr-row"><span>Material Consumption</span><span>{{ number_format($d['cost_of_sales']['material_cost'],2) }} ETB</span></div>
        <div class="fr-row"><span>Wastage Cost</span><span>{{ number_format($d['cost_of_sales']['wastage_cost'],2) }} ETB</span></div>
        <div class="fr-row total"><span>Total Cost of Sales</span><span>{{ number_format($d['cost_of_sales']['total_cogs'],2) }} ETB</span></div>
        <div class="fr-row profit"><span>Gross Profit</span><span>{{ number_format($d['gross_profit'],2) }} ETB ({{ $d['gross_margin_pct'] }}%)</span></div>
    </div>

    <div class="fr-section">
        <h3>Operating Expenses</h3>
        @foreach($d['operating_expenses']['breakdown'] as $exp)
        <div class="fr-row sub"><span>{{ $exp['category'] }}</span><span>{{ number_format($exp['amount'],2) }} ETB</span></div>
        @endforeach
        <div class="fr-row sub"><span>Payroll (Gross)</span><span>{{ number_format($d['operating_expenses']['payroll'],2) }} ETB</span></div>
        <div class="fr-row sub"><span>Employer Pension (11%)</span><span>{{ number_format($d['operating_expenses']['employer_pension'],2) }} ETB</span></div>
        <div class="fr-row total"><span>Total Operating Expenses</span><span>{{ number_format($d['operating_expenses']['total'],2) }} ETB</span></div>
    </div>

    <div class="fr-section">
        <div class="fr-row {{ $d['net_profit']>=0 ? 'profit' : 'loss' }}">
            <span>NET PROFIT {{ $d['net_profit']>=0 ? '✅' : '❌' }}</span>
            <span>{{ number_format($d['net_profit'],2) }} ETB ({{ $d['net_margin_pct'] }}%)</span>
        </div>
    </div>

@elseif($this->reportType==='bs')
    @php $d = $this->reportData @endphp
    <p style="font-size:.78rem;color:#94a3b8;margin-bottom:1rem">As of: {{ $d['as_of'] }}</p>

    <div class="fr-grid2">
        <div class="fr-section">
            <h3>🏦 Assets</h3>
            <div class="fr-row"><span>Cash & Bank</span><span>{{ number_format($d['assets']['cash_and_bank'],2) }} ETB</span></div>
            <div class="fr-row"><span>Accounts Receivable</span><span>{{ number_format($d['assets']['accounts_receivable'],2) }} ETB</span></div>
            <div class="fr-row"><span>Inventory</span><span>{{ number_format($d['assets']['inventory'],2) }} ETB</span></div>
            <div class="fr-row total"><span>Total Assets</span><span>{{ number_format($d['assets']['total'],2) }} ETB</span></div>
        </div>
        <div>
            <div class="fr-section">
                <h3>📋 Liabilities</h3>
                <div class="fr-row"><span>Accounts Payable</span><span>{{ number_format($d['liabilities']['accounts_payable'],2) }} ETB</span></div>
                <div class="fr-row"><span>VAT Payable</span><span>{{ number_format($d['liabilities']['vat_payable'],2) }} ETB</span></div>
                <div class="fr-row"><span>Payroll Payable</span><span>{{ number_format($d['liabilities']['payroll_payable'],2) }} ETB</span></div>
                <div class="fr-row total"><span>Total Liabilities</span><span>{{ number_format($d['liabilities']['total'],2) }} ETB</span></div>
            </div>
            <div class="fr-section">
                <h3>💚 Equity</h3>
                <div class="fr-row"><span>Retained Earnings</span><span>{{ number_format($d['equity']['retained_earnings'],2) }} ETB</span></div>
                <div class="fr-row total"><span>Total Equity</span><span>{{ number_format($d['equity']['total'],2) }} ETB</span></div>
            </div>
            <div class="fr-section" style="text-align:center">
                <span class="fr-badge {{ $d['check_balanced'] ? 'green' : 'red' }}">
                    {{ $d['check_balanced'] ? '✅ Balanced' : '❌ Not Balanced' }}
                </span>
            </div>
        </div>
    </div>

@elseif($this->reportType==='cf')
    @php $d = $this->reportData @endphp
    <p style="font-size:.78rem;color:#94a3b8;margin-bottom:1rem">Period: {{ $d['period']['from'] }} → {{ $d['period']['to'] }}</p>

    <div class="fr-section">
        <h3>💰 Cash Inflows</h3>
        <div class="fr-row"><span>Customer Payments Received</span><span>{{ number_format($d['inflows']['customer_payments'],2) }} ETB</span></div>
        <div class="fr-row total"><span>Total Inflows</span><span>{{ number_format($d['inflows']['customer_payments'],2) }} ETB</span></div>
    </div>
    <div class="fr-section">
        <h3>💸 Cash Outflows</h3>
        <div class="fr-row"><span>Operating Expenses</span><span>{{ number_format($d['outflows']['expenses'],2) }} ETB</span></div>
        <div class="fr-row"><span>Payroll (Net)</span><span>{{ number_format($d['outflows']['payroll'],2) }} ETB</span></div>
        <div class="fr-row"><span>Supplier Purchases</span><span>{{ number_format($d['outflows']['purchases'],2) }} ETB</span></div>
        <div class="fr-row total"><span>Total Outflows</span><span>{{ number_format($d['outflows']['total'],2) }} ETB</span></div>
    </div>
    <div class="fr-section">
        <div class="fr-row {{ $d['net_cash_flow']>=0 ? 'profit' : 'loss' }}">
            <span>NET CASH FLOW {{ $d['net_cash_flow']>=0 ? '✅' : '⚠️' }}</span>
            <span>{{ number_format($d['net_cash_flow'],2) }} ETB</span>
        </div>
    </div>

@elseif($this->reportType==='vat')
    @php $d = $this->reportData @endphp
    <p style="font-size:.78rem;color:#94a3b8;margin-bottom:1rem">Year: {{ $d['year'] }} &nbsp;|&nbsp; VAT Rate: 15% (Ethiopian standard)</p>

    <div class="fr-grid2" style="margin-bottom:1rem">
        <div class="fr-kpi"><div class="fr-kpi-num">{{ number_format($d['annual_output'],2) }} ETB</div><div class="fr-kpi-lbl">Annual Output VAT Collected</div></div>
        <div class="fr-kpi" style="border-color:#fecaca"><div class="fr-kpi-num" style="color:#b91c1c">{{ number_format($d['annual_payable'],2) }} ETB</div><div class="fr-kpi-lbl">Annual VAT Payable to ERCA</div></div>
    </div>

    <div class="fr-section">
        <h3>Monthly VAT Breakdown</h3>
        <div class="fr-vat-row fr-vat-head">
            <span>Month</span><span>Output VAT</span><span>Input VAT</span><span>Payable</span>
        </div>
        @foreach($d['months'] as $m)
        <div class="fr-vat-row">
            <span>{{ $m['period'] }}</span>
            <span>{{ number_format($m['output_vat'],2) }}</span>
            <span>{{ number_format($m['input_vat'],2) }}</span>
            <span style="font-weight:600;color:{{ $m['vat_payable']>0 ? '#b91c1c' : '#374151' }}">
                {{ number_format($m['vat_payable'],2) }}
            </span>
        </div>
        @endforeach
        <div class="fr-vat-row" style="font-weight:700;color:#0f172a;border-top:2px solid #e2e8f0;padding-top:.5rem">
            <span>TOTAL</span>
            <span>{{ number_format($d['annual_output'],2) }}</span>
            <span>{{ number_format($d['annual_input'],2) }}</span>
            <span style="color:#b91c1c">{{ number_format($d['annual_payable'],2) }}</span>
        </div>
    </div>
@endif

</div>
</x-filament-panels::page>
