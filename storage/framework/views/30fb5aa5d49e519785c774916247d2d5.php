<?php if (isset($component)) { $__componentOriginal166a02a7c5ef5a9331faf66fa665c256 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal166a02a7c5ef5a9331faf66fa665c256 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'filament-panels::components.page.index','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('filament-panels::page'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<style>
.et-wrap{font-family:ui-sans-serif,system-ui,sans-serif;max-width:960px}
.et-tabs{display:flex;gap:.4rem;flex-wrap:wrap;margin-bottom:1.25rem}
.et-tab{padding:.42rem 1rem;border-radius:8px;font-size:.8rem;font-weight:600;cursor:pointer;border:1.5px solid #e2e8f0;background:#f8fafc;color:#374151;transition:background .1s,color .1s;user-select:none}
.et-tab:hover{background:#e0f2fe;border-color:#bae6fd}
.et-tab.active{background:#0ea5e9;border-color:#0ea5e9;color:#fff}
.et-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:.85rem;margin-bottom:1.25rem}
.et-kpi{background:#fff;border:1px solid #e2e8f0;border-radius:11px;padding:.9rem 1.1rem}
.et-kpi-label{font-size:.68rem;color:#64748b;margin-bottom:.2rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em}
.et-kpi-value{font-size:1.3rem;font-weight:800;color:#0f172a;line-height:1.1}
.et-kpi-sub{font-size:.68rem;color:#94a3b8;margin-top:.2rem}
.et-kpi.warn .et-kpi-value{color:#d97706}
.et-kpi.danger .et-kpi-value{color:#ef4444}
.et-kpi.success .et-kpi-value{color:#10b981}
.et-section{background:#fff;border:1px solid #e2e8f0;border-radius:11px;padding:1.1rem 1.25rem;margin-bottom:.85rem}
.et-section h3{font-size:.84rem;font-weight:700;color:#0f172a;margin:0 0 .65rem;padding-bottom:.45rem;border-bottom:1px solid #f1f5f9}
.et-row{display:flex;justify-content:space-between;padding:.3rem 0;font-size:.8rem;border-bottom:1px solid #f8fafc}
.et-row:last-child{border-bottom:none}
.et-row.total{font-weight:700;color:#0f172a;padding-top:.45rem;border-top:2px solid #e2e8f0;border-bottom:none}
.et-row.red{color:#ef4444} .et-row.green{color:#10b981} .et-row.warn{color:#d97706}
.et-row.sub{padding-left:1rem;color:#64748b;font-size:.76rem}
.et-badge{display:inline-block;padding:.12rem .55rem;border-radius:999px;font-size:.68rem;font-weight:700}
.et-badge.green{background:#dcfce7;color:#15803d} .et-badge.red{background:#fee2e2;color:#b91c1c}
.et-badge.blue{background:#dbeafe;color:#1d4ed8} .et-badge.amber{background:#fef9c3;color:#92400e}
.et-cal-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(130px,1fr));gap:.5rem}
.et-cal-month{background:#f8fafc;border:1px solid #e2e8f0;border-radius:9px;padding:.6rem .7rem}
.et-cal-month-name{font-size:.72rem;font-weight:700;color:#374151;margin-bottom:.35rem}
.et-cal-line{font-size:.68rem;color:#64748b;display:flex;justify-content:space-between;padding:.05rem 0}
.et-cal-line.red{color:#ef4444;font-weight:600}
.et-filter{display:flex;gap:.6rem;margin-bottom:1.1rem;align-items:flex-end;flex-wrap:wrap}
.et-filter label{font-size:.72rem;font-weight:600;color:#374151;display:block;margin-bottom:.2rem}
.et-filter input{height:34px;border:1.5px solid #e2e8f0;border-radius:7px;padding:0 .6rem;font-size:.8rem;color:#1e293b;background:#f8fafc;min-width:120px}
.et-btn{background:linear-gradient(135deg,#0ea5e9,#0284c7);color:#fff;border:none;border-radius:8px;padding:.42rem 1.1rem;font-weight:700;font-size:.78rem;cursor:pointer;height:34px}
.et-rates-tbl{width:100%;border-collapse:collapse;font-size:.79rem}
.et-rates-tbl th{text-align:left;padding:.35rem .5rem;border-bottom:2px solid #e2e8f0;color:#374151;font-weight:700}
.et-rates-tbl td{padding:.3rem .5rem;border-bottom:1px solid #f8fafc;color:#374151}
.et-rates-tbl tr:last-child td{border-bottom:none}
.et-loading{color:#94a3b8;font-size:.82rem;padding:2rem 0;text-align:center}
.et-grid2{display:grid;grid-template-columns:1fr 1fr;gap:.85rem}
@media(max-width:640px){.et-grid2{grid-template-columns:1fr}}
</style>

<div class="et-wrap">


<div class="et-tabs">
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = [
        'overview' => '📊 Overview',
        'vat'      => '🧾 VAT',
        'wht'      => '🏦 Withholding',
        'bit'      => '🏛 Income Tax',
        'calendar' => '📅 Calendar',
        'profile'  => '⚙️ Profile',
    ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $lbl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
        <button wire:click="switchTab('<?php echo e($key); ?>')"
                wire:loading.attr="disabled"
                wire:target="switchTab('<?php echo e($key); ?>')"
                class="et-tab <?php echo e($this->activeTab === $key ? 'active' : ''); ?>">
            <?php echo e($lbl); ?>

            <span wire:loading wire:target="switchTab('<?php echo e($key); ?>')" style="margin-left:.35rem;opacity:.6">⟳</span>
        </button>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
</div>


<div class="et-filter">
    <div><label>Period (YYYY-MM)</label><input type="text" wire:model="period" placeholder="2026-12" maxlength="7" /></div>
    <div><label>Tax Year</label><input type="text" wire:model="taxYear" placeholder="2026/2027" maxlength="9" /></div>
    <button class="et-btn" wire:click="refresh" wire:loading.attr="disabled">
        <span wire:loading.remove wire:target="refresh">↺ Refresh</span>
        <span wire:loading wire:target="refresh">Loading…</span>
    </button>
</div>


<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($this->activeTab === 'overview'): ?>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$this->vat || !$this->wht || !$this->bit): ?>
        <div class="et-loading">Loading tax summary…</div>
    <?php else: ?>
    <?php $vat=$this->vat; $wht=$this->wht; $bit=$this->bit; $pro=$this->profile; ?>
    <div class="et-grid">
        <div class="et-kpi <?php echo e($vat['vat_payable']>0?'warn':'success'); ?>">
            <div class="et-kpi-label">VAT Payable (<?php echo e($vat['period']); ?>)</div>
            <div class="et-kpi-value"><?php echo e(number_format($vat['vat_payable'],2)); ?> ETB</div>
            <div class="et-kpi-sub">Due <?php echo e($vat['due_date']); ?></div>
        </div>
        <div class="et-kpi <?php echo e($wht['net_wht_payable_to_erca']>0?'warn':'success'); ?>">
            <div class="et-kpi-label">WHT Payable (<?php echo e($wht['period']); ?>)</div>
            <div class="et-kpi-value"><?php echo e(number_format($wht['net_wht_payable_to_erca'],2)); ?> ETB</div>
            <div class="et-kpi-sub">Due <?php echo e($wht['due_date']); ?></div>
        </div>
        <div class="et-kpi <?php echo e($bit['net_tax_payable']>0?'danger':'success'); ?>">
            <div class="et-kpi-label">Business Income Tax (<?php echo e($bit['tax_year']); ?>)</div>
            <div class="et-kpi-value"><?php echo e(number_format($bit['net_tax_payable'],2)); ?> ETB</div>
            <div class="et-kpi-sub">Due <?php echo e($bit['due_date']); ?></div>
        </div>
        <div class="et-kpi <?php echo e($pro['vat_registered']?'success':'warn'); ?>">
            <div class="et-kpi-label">VAT Status</div>
            <div class="et-kpi-value" style="font-size:.95rem"><?php echo e($pro['vat_registered']?'✅ Registered':'⚠️ Not Registered'); ?></div>
            <div class="et-kpi-sub">Category <?php echo e($pro['taxpayer_category']); ?> | TIN: <?php echo e($pro['tin']??'Not set'); ?></div>
        </div>
    </div>
    <div class="et-section">
        <h3>Ethiopian Tax Rates Reference</h3>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = [
            ['VAT Rate',               '15% on taxable turnover'],
            ['VAT Registration Threshold','ETB 1,000,000 / year'],
            ['Corporate Tax Rate',     '30% of taxable income'],
            ['TOT Goods (non-VAT)',    '2%'],
            ['TOT Services (non-VAT)', '10%'],
            ['Employment Tax',         '0–35% (progressive)'],
            ['Employee Pension',       '7% of basic salary'],
            ['Employer Pension',       '11% of basic salary'],
            ['WHT Goods',              '2% (above ETB 10,000)'],
            ['WHT Services',           '2–15%'],
            ['Fiscal Year',            'Hamle 1 (Jul 8) – Sene 30 (Jul 7)'],
        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$k,$v]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
        <div class="et-row"><span><?php echo e($k); ?></span><span style="font-weight:600;color:#0ea5e9"><?php echo e($v); ?></span></div>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
    </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>


<?php elseif($this->activeTab === 'vat'): ?>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$this->vat): ?>
        <div class="et-loading">Loading VAT data…</div>
    <?php else: ?>
    <?php $vat=$this->vat; ?>
    <div class="et-grid">
        <div class="et-kpi"><div class="et-kpi-label">Output VAT Collected</div><div class="et-kpi-value"><?php echo e(number_format($vat['output_vat'],2)); ?> ETB</div><div class="et-kpi-sub">From sales invoices</div></div>
        <div class="et-kpi"><div class="et-kpi-label">Input VAT Paid</div><div class="et-kpi-value"><?php echo e(number_format($vat['input_vat'],2)); ?> ETB</div><div class="et-kpi-sub">On purchases</div></div>
        <div class="et-kpi <?php echo e($vat['vat_payable']>0?'danger':'success'); ?>"><div class="et-kpi-label">Net VAT Payable to ERCA</div><div class="et-kpi-value"><?php echo e(number_format($vat['vat_payable'],2)); ?> ETB</div><div class="et-kpi-sub">Due: <?php echo e($vat['due_date']); ?></div></div>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($vat['vat_refundable']>0): ?><div class="et-kpi success"><div class="et-kpi-label">VAT Refundable</div><div class="et-kpi-value"><?php echo e(number_format($vat['vat_refundable'],2)); ?> ETB</div></div><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
    <div class="et-section">
        <h3>VAT Return — <?php echo e($vat['period']); ?></h3>
        <div class="et-row"><span>Standard Rate</span><span><?php echo e($vat['rate']); ?></span></div>
        <div class="et-row green"><span>(+) Output VAT — Sales</span><span><?php echo e(number_format($vat['output_vat'],2)); ?> ETB</span></div>
        <div class="et-row red"><span>(−) Input VAT — Purchases</span><span><?php echo e(number_format($vat['input_vat'],2)); ?> ETB</span></div>
        <div class="et-row total <?php echo e($vat['vat_payable']>0?'red':'green'); ?>"><span>NET VAT PAYABLE TO ERCA</span><span><?php echo e(number_format($vat['vat_payable'],2)); ?> ETB</span></div>
        <div class="et-row" style="font-size:.72rem;color:#94a3b8;margin-top:.4rem"><span>Monthly declaration due</span><span><?php echo e($vat['due_date']); ?></span></div>
    </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>


<?php elseif($this->activeTab === 'wht'): ?>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$this->wht): ?>
        <div class="et-loading">Loading WHT data…</div>
    <?php else: ?>
    <?php $wht=$this->wht; ?>
    <div class="et-grid">
        <div class="et-kpi warn"><div class="et-kpi-label">Withheld from Suppliers</div><div class="et-kpi-value"><?php echo e(number_format($wht['withheld_from_suppliers']['wht_amount'],2)); ?> ETB</div><div class="et-kpi-sub"><?php echo e($wht['withheld_from_suppliers']['transactions']); ?> transactions</div></div>
        <div class="et-kpi"><div class="et-kpi-label">Suffered from Customers</div><div class="et-kpi-value"><?php echo e(number_format($wht['suffered_from_customers']['wht_amount'],2)); ?> ETB</div><div class="et-kpi-sub">Credit against BIT</div></div>
        <div class="et-kpi danger"><div class="et-kpi-label">Net WHT Payable to ERCA</div><div class="et-kpi-value"><?php echo e(number_format($wht['net_wht_payable_to_erca'],2)); ?> ETB</div><div class="et-kpi-sub">Due: <?php echo e($wht['due_date']); ?></div></div>
    </div>
    <div class="et-section">
        <h3>Ethiopian WHT Rate Schedule</h3>
        <table class="et-rates-tbl">
            <tr><th>Payment Type</th><th>Rate</th><th>WHT on ETB 100k</th><th>Threshold</th></tr>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = \App\Services\EthiopianTaxService::DEFAULT_WHT_RATES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
            <?php $calc = \App\Services\EthiopianTaxService::calculateWHT($this->profile['printing_press_id'] ?? 1, 100000, $r['type']); ?>
            <tr>
                <td><?php echo e($r['description']); ?></td>
                <td style="font-weight:700;color:#0ea5e9"><?php echo e($r['rate']); ?>%</td>
                <td style="font-weight:600"><?php echo e($calc['applicable'] ? 'ETB '.number_format($calc['wht_amount'],0) : '—'); ?></td>
                <td style="font-size:.72rem;color:#94a3b8"><?php echo e($r['threshold']>0 ? 'ETB '.number_format($r['threshold']) : 'All'); ?></td>
            </tr>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </table>
    </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>


<?php elseif($this->activeTab === 'bit'): ?>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$this->bit): ?>
        <div class="et-loading">Loading BIT data…</div>
    <?php else: ?>
    <?php $bit=$this->bit; ?>
    <div class="et-grid">
        <div class="et-kpi"><div class="et-kpi-label">Gross Revenue</div><div class="et-kpi-value"><?php echo e(number_format($bit['gross_revenue'],2)); ?></div></div>
        <div class="et-kpi"><div class="et-kpi-label">Taxable Income</div><div class="et-kpi-value"><?php echo e(number_format($bit['taxable_income'],2)); ?></div></div>
        <div class="et-kpi warn"><div class="et-kpi-label">Tax Liability (30%)</div><div class="et-kpi-value"><?php echo e(number_format($bit['tax_liability'],2)); ?> ETB</div></div>
        <div class="et-kpi danger"><div class="et-kpi-label">Net BIT Payable</div><div class="et-kpi-value"><?php echo e(number_format($bit['net_tax_payable'],2)); ?> ETB</div><div class="et-kpi-sub">Due <?php echo e($bit['due_date']); ?></div></div>
    </div>
    <div class="et-section">
        <h3>Business Income Tax Computation — <?php echo e($bit['tax_year']); ?></h3>
        <div class="et-row" style="font-size:.72rem;color:#94a3b8"><span>Fiscal Period</span><span><?php echo e($bit['fiscal_period']['from']); ?> → <?php echo e($bit['fiscal_period']['to']); ?></span></div>
        <div class="et-row"><span>Gross Revenue</span><span><?php echo e(number_format($bit['gross_revenue'],2)); ?> ETB</span></div>
        <div class="et-row sub"><span>(−) Cost of Sales</span><span><?php echo e(number_format($bit['cost_of_sales'],2)); ?> ETB</span></div>
        <div class="et-row total"><span>Gross Profit</span><span><?php echo e(number_format($bit['gross_profit'],2)); ?> ETB</span></div>
        <div class="et-row sub"><span>(−) Operating Expenses</span><span><?php echo e(number_format($bit['operating_expenses'],2)); ?> ETB</span></div>
        <div class="et-row sub"><span>(−) Payroll Cost</span><span><?php echo e(number_format($bit['payroll_cost'],2)); ?> ETB</span></div>
        <div class="et-row sub"><span>(−) Depreciation</span><span><?php echo e(number_format($bit['depreciation'],2)); ?> ETB</span></div>
        <div class="et-row total"><span>Taxable Income</span><span><?php echo e(number_format($bit['taxable_income'],2)); ?> ETB</span></div>
        <div class="et-row warn"><span>× Tax Rate</span><span><?php echo e($bit['tax_rate']); ?></span></div>
        <div class="et-row warn"><span>Tax Liability</span><span><?php echo e(number_format($bit['tax_liability'],2)); ?> ETB</span></div>
        <div class="et-row sub green"><span>(−) WHT Credits</span><span><?php echo e(number_format($bit['wht_credits'],2)); ?> ETB</span></div>
        <div class="et-row total red"><span>NET TAX PAYABLE TO ERCA</span><span><?php echo e(number_format($bit['net_tax_payable'],2)); ?> ETB</span></div>
    </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>


<?php elseif($this->activeTab === 'calendar'): ?>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$this->calendar): ?>
        <div class="et-loading">Loading calendar…</div>
    <?php else: ?>
    <?php $cal=$this->calendar; ?>
    <div class="et-section">
        <h3>Tax Obligation Calendar — <?php echo e($cal['year']); ?></h3>
        <div class="et-cal-grid">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $cal['months']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
            <?php
                $hasVat  = $m['vat']['payable'] > 0;
                $hasWht  = $m['wht']['payable'] > 0;
                $hasPay  = $m['payroll_tax']['total_to_erca'] > 0;
                $anyDue  = $hasVat || $hasWht || $hasPay;
            ?>
            <div class="et-cal-month" style="<?php echo e($anyDue ? 'border-color:#fca5a5' : ''); ?>">
                <div class="et-cal-month-name"><?php echo e(\Carbon\Carbon::parse($m['month'].'-01')->format('M Y')); ?></div>
                <div class="et-cal-line <?php echo e($hasVat?'red':''); ?>">
                    <span>VAT</span><span><?php echo e($hasVat ? number_format($m['vat']['payable'],0) : '—'); ?></span>
                </div>
                <div class="et-cal-line <?php echo e($hasWht?'red':''); ?>">
                    <span>WHT</span><span><?php echo e($hasWht ? number_format($m['wht']['payable'],0) : '—'); ?></span>
                </div>
                <div class="et-cal-line <?php echo e($hasPay?'red':''); ?>">
                    <span>Payroll</span><span><?php echo e($hasPay ? number_format($m['payroll_tax']['total_to_erca'],0) : '—'); ?></span>
                </div>
                <div class="et-cal-line" style="font-size:.62rem;color:#94a3b8;margin-top:.2rem">
                    <span>Due</span><span><?php echo e(substr($m['due_date'],5)); ?></span>
                </div>
            </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </div>
    </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>


<?php elseif($this->activeTab === 'profile'): ?>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$this->profile): ?>
        <div class="et-loading">Loading profile…</div>
    <?php else: ?>
    <?php $pro=$this->profile; ?>
    <div class="et-section">
        <h3>Taxpayer Profile</h3>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = [
            ['TIN Number',            $pro['tin'] ?? '—'],
            ['VAT Reg. Number',       $pro['vat_registration_number'] ?? '—'],
            ['VAT Registered',        $pro['vat_registered'] ? '✅ Yes' : '⚠️ No'],
            ['VAT Reg. Date',         $pro['vat_registration_date'] ?? '—'],
            ['Taxpayer Category',     'Category '.$pro['taxpayer_category'].' ('.(match($pro['taxpayer_category']){'A'=>'>ETB 500k','B'=>'ETB 100k–500k','C'=>'<ETB 100k',default=>''}).')'],
            ['VAT Threshold',         'ETB '.number_format($pro['vat_threshold'])],
            ['Tax Jurisdiction',      $pro['tax_jurisdiction'] ?? 'ERCA'],
            ['Business Type',         $pro['business_type'] ?? '—'],
            ['Sector',                $pro['sector']],
            ['VAT Inclusive Prices',  $pro['vat_inclusive_prices'] ? 'Yes' : 'No'],
            ['Fiscal Year End',       $pro['fiscal_year_end'].' (Ethiopian Hamle)'],
        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$k,$v]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
        <div class="et-row"><span><?php echo e($k); ?></span><span style="font-weight:600"><?php echo e($v); ?></span></div>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
    </div>
    <div style="font-size:.74rem;color:#94a3b8;margin-top:.5rem">
        Update taxpayer details via <code style="background:#f1f5f9;padding:.1rem .3rem;border-radius:3px">PUT /api/v1/tax/profile</code>
    </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

</div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal166a02a7c5ef5a9331faf66fa665c256)): ?>
<?php $attributes = $__attributesOriginal166a02a7c5ef5a9331faf66fa665c256; ?>
<?php unset($__attributesOriginal166a02a7c5ef5a9331faf66fa665c256); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal166a02a7c5ef5a9331faf66fa665c256)): ?>
<?php $component = $__componentOriginal166a02a7c5ef5a9331faf66fa665c256; ?>
<?php unset($__componentOriginal166a02a7c5ef5a9331faf66fa665c256); ?>
<?php endif; ?>
<?php /**PATH C:\Users\IN-TECH\Desktop\Printing_House_Management\phms\resources\views/filament/pages/ethiopian-tax.blade.php ENDPATH**/ ?>