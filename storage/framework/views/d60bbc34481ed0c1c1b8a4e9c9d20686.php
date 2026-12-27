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


<div class="fr-tabs">
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = ['pl'=>'📈 Profit & Loss','bs'=>'🏦 Balance Sheet','cf'=>'💸 Cash Flow','vat'=>'🧾 VAT Report']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
        <button wire:click="switchReportType('<?php echo e($key); ?>')"
                wire:loading.attr="disabled"
                wire:target="switchReportType('<?php echo e($key); ?>')"
                class="fr-tab <?php echo e($this->reportType===$key ? 'active' : ''); ?>">
            <?php echo e($label); ?>

            <span wire:loading wire:target="switchReportType('<?php echo e($key); ?>')" style="margin-left:.3rem;opacity:.6">⟳</span>
        </button>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
</div>


<div class="fr-filters">
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(in_array($this->reportType, ['pl','cf'])): ?>
        <div>
            <label>From</label>
            <input type="date" wire:model="fromDate" />
        </div>
        <div>
            <label>To</label>
            <input type="date" wire:model="toDate" />
        </div>
    <?php elseif($this->reportType==='bs'): ?>
        <div>
            <label>As of Date</label>
            <input type="date" wire:model="asOfDate" />
        </div>
    <?php elseif($this->reportType==='vat'): ?>
        <div>
            <label>Year</label>
            <select wire:model="vatYear">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php for($y=now()->year; $y>=now()->year-3; $y--): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <option value="<?php echo e($y); ?>"><?php echo e($y); ?></option>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </select>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <button class="fr-btn" wire:click="generateReport">Generate</button>
</div>

<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$this->reportData): ?>
    <div style="text-align:center;color:#94a3b8;padding:3rem">No data — select a press and generate the report.</div>
<?php elseif($this->reportType==='pl'): ?>
    <?php $d = $this->reportData ?>
    <p style="font-size:.78rem;color:#94a3b8;margin-bottom:1rem">Period: <?php echo e($d['period']['from']); ?> → <?php echo e($d['period']['to']); ?></p>

    
    <div class="fr-grid2" style="margin-bottom:1rem">
        <div class="fr-kpi"><div class="fr-kpi-num"><?php echo e(number_format($d['revenue']['net_revenue'],2)); ?> ETB</div><div class="fr-kpi-lbl">Net Revenue</div></div>
        <div class="fr-kpi"><div class="fr-kpi-num"><?php echo e(number_format($d['gross_profit'],2)); ?> ETB</div><div class="fr-kpi-lbl">Gross Profit (<?php echo e($d['gross_margin_pct']); ?>%)</div></div>
        <div class="fr-kpi" style="border-color:<?php echo e($d['net_profit']>=0 ? '#bbf7d0' : '#fecaca'); ?>">
            <div class="fr-kpi-num" style="color:<?php echo e($d['net_profit']>=0 ? '#15803d' : '#b91c1c'); ?>"><?php echo e(number_format($d['net_profit'],2)); ?> ETB</div>
            <div class="fr-kpi-lbl">Net Profit (<?php echo e($d['net_margin_pct']); ?>%)</div></div>
        <div class="fr-kpi"><div class="fr-kpi-num"><?php echo e(number_format($d['operating_expenses']['total'],2)); ?> ETB</div><div class="fr-kpi-lbl">Total Operating Expenses</div></div>
    </div>

    <div class="fr-section">
        <h3>Revenue</h3>
        <div class="fr-row"><span>Gross Revenue</span><span><?php echo e(number_format($d['revenue']['gross_revenue'],2)); ?> ETB</span></div>
        <div class="fr-row sub"><span>Less: Discounts</span><span>(<?php echo e(number_format($d['revenue']['discounts'],2)); ?>) ETB</span></div>
        <div class="fr-row total"><span>Net Revenue</span><span><?php echo e(number_format($d['revenue']['net_revenue'],2)); ?> ETB</span></div>
    </div>

    <div class="fr-section">
        <h3>Cost of Sales</h3>
        <div class="fr-row"><span>Material Consumption</span><span><?php echo e(number_format($d['cost_of_sales']['material_cost'],2)); ?> ETB</span></div>
        <div class="fr-row"><span>Wastage Cost</span><span><?php echo e(number_format($d['cost_of_sales']['wastage_cost'],2)); ?> ETB</span></div>
        <div class="fr-row total"><span>Total Cost of Sales</span><span><?php echo e(number_format($d['cost_of_sales']['total_cogs'],2)); ?> ETB</span></div>
        <div class="fr-row profit"><span>Gross Profit</span><span><?php echo e(number_format($d['gross_profit'],2)); ?> ETB (<?php echo e($d['gross_margin_pct']); ?>%)</span></div>
    </div>

    <div class="fr-section">
        <h3>Operating Expenses</h3>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $d['operating_expenses']['breakdown']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $exp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
        <div class="fr-row sub"><span><?php echo e($exp['category']); ?></span><span><?php echo e(number_format($exp['amount'],2)); ?> ETB</span></div>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        <div class="fr-row sub"><span>Payroll (Gross)</span><span><?php echo e(number_format($d['operating_expenses']['payroll'],2)); ?> ETB</span></div>
        <div class="fr-row sub"><span>Employer Pension (11%)</span><span><?php echo e(number_format($d['operating_expenses']['employer_pension'],2)); ?> ETB</span></div>
        <div class="fr-row total"><span>Total Operating Expenses</span><span><?php echo e(number_format($d['operating_expenses']['total'],2)); ?> ETB</span></div>
    </div>

    <div class="fr-section">
        <div class="fr-row <?php echo e($d['net_profit']>=0 ? 'profit' : 'loss'); ?>">
            <span>NET PROFIT <?php echo e($d['net_profit']>=0 ? '✅' : '❌'); ?></span>
            <span><?php echo e(number_format($d['net_profit'],2)); ?> ETB (<?php echo e($d['net_margin_pct']); ?>%)</span>
        </div>
    </div>

<?php elseif($this->reportType==='bs'): ?>
    <?php $d = $this->reportData ?>
    <p style="font-size:.78rem;color:#94a3b8;margin-bottom:1rem">As of: <?php echo e($d['as_of']); ?></p>

    <div class="fr-grid2">
        <div class="fr-section">
            <h3>🏦 Assets</h3>
            <div class="fr-row"><span>Cash & Bank</span><span><?php echo e(number_format($d['assets']['cash_and_bank'],2)); ?> ETB</span></div>
            <div class="fr-row"><span>Accounts Receivable</span><span><?php echo e(number_format($d['assets']['accounts_receivable'],2)); ?> ETB</span></div>
            <div class="fr-row"><span>Inventory</span><span><?php echo e(number_format($d['assets']['inventory'],2)); ?> ETB</span></div>
            <div class="fr-row total"><span>Total Assets</span><span><?php echo e(number_format($d['assets']['total'],2)); ?> ETB</span></div>
        </div>
        <div>
            <div class="fr-section">
                <h3>📋 Liabilities</h3>
                <div class="fr-row"><span>Accounts Payable</span><span><?php echo e(number_format($d['liabilities']['accounts_payable'],2)); ?> ETB</span></div>
                <div class="fr-row"><span>VAT Payable</span><span><?php echo e(number_format($d['liabilities']['vat_payable'],2)); ?> ETB</span></div>
                <div class="fr-row"><span>Payroll Payable</span><span><?php echo e(number_format($d['liabilities']['payroll_payable'],2)); ?> ETB</span></div>
                <div class="fr-row total"><span>Total Liabilities</span><span><?php echo e(number_format($d['liabilities']['total'],2)); ?> ETB</span></div>
            </div>
            <div class="fr-section">
                <h3>💚 Equity</h3>
                <div class="fr-row"><span>Retained Earnings</span><span><?php echo e(number_format($d['equity']['retained_earnings'],2)); ?> ETB</span></div>
                <div class="fr-row total"><span>Total Equity</span><span><?php echo e(number_format($d['equity']['total'],2)); ?> ETB</span></div>
            </div>
            <div class="fr-section" style="text-align:center">
                <span class="fr-badge <?php echo e($d['check_balanced'] ? 'green' : 'red'); ?>">
                    <?php echo e($d['check_balanced'] ? '✅ Balanced' : '❌ Not Balanced'); ?>

                </span>
            </div>
        </div>
    </div>

<?php elseif($this->reportType==='cf'): ?>
    <?php $d = $this->reportData ?>
    <p style="font-size:.78rem;color:#94a3b8;margin-bottom:1rem">Period: <?php echo e($d['period']['from']); ?> → <?php echo e($d['period']['to']); ?></p>

    <div class="fr-section">
        <h3>💰 Cash Inflows</h3>
        <div class="fr-row"><span>Customer Payments Received</span><span><?php echo e(number_format($d['inflows']['customer_payments'],2)); ?> ETB</span></div>
        <div class="fr-row total"><span>Total Inflows</span><span><?php echo e(number_format($d['inflows']['customer_payments'],2)); ?> ETB</span></div>
    </div>
    <div class="fr-section">
        <h3>💸 Cash Outflows</h3>
        <div class="fr-row"><span>Operating Expenses</span><span><?php echo e(number_format($d['outflows']['expenses'],2)); ?> ETB</span></div>
        <div class="fr-row"><span>Payroll (Net)</span><span><?php echo e(number_format($d['outflows']['payroll'],2)); ?> ETB</span></div>
        <div class="fr-row"><span>Supplier Purchases</span><span><?php echo e(number_format($d['outflows']['purchases'],2)); ?> ETB</span></div>
        <div class="fr-row total"><span>Total Outflows</span><span><?php echo e(number_format($d['outflows']['total'],2)); ?> ETB</span></div>
    </div>
    <div class="fr-section">
        <div class="fr-row <?php echo e($d['net_cash_flow']>=0 ? 'profit' : 'loss'); ?>">
            <span>NET CASH FLOW <?php echo e($d['net_cash_flow']>=0 ? '✅' : '⚠️'); ?></span>
            <span><?php echo e(number_format($d['net_cash_flow'],2)); ?> ETB</span>
        </div>
    </div>

<?php elseif($this->reportType==='vat'): ?>
    <?php $d = $this->reportData ?>
    <p style="font-size:.78rem;color:#94a3b8;margin-bottom:1rem">Year: <?php echo e($d['year']); ?> &nbsp;|&nbsp; VAT Rate: 15% (Ethiopian standard)</p>

    <div class="fr-grid2" style="margin-bottom:1rem">
        <div class="fr-kpi"><div class="fr-kpi-num"><?php echo e(number_format($d['annual_output'],2)); ?> ETB</div><div class="fr-kpi-lbl">Annual Output VAT Collected</div></div>
        <div class="fr-kpi" style="border-color:#fecaca"><div class="fr-kpi-num" style="color:#b91c1c"><?php echo e(number_format($d['annual_payable'],2)); ?> ETB</div><div class="fr-kpi-lbl">Annual VAT Payable to ERCA</div></div>
    </div>

    <div class="fr-section">
        <h3>Monthly VAT Breakdown</h3>
        <div class="fr-vat-row fr-vat-head">
            <span>Month</span><span>Output VAT</span><span>Input VAT</span><span>Payable</span>
        </div>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $d['months']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
        <div class="fr-vat-row">
            <span><?php echo e($m['period']); ?></span>
            <span><?php echo e(number_format($m['output_vat'],2)); ?></span>
            <span><?php echo e(number_format($m['input_vat'],2)); ?></span>
            <span style="font-weight:600;color:<?php echo e($m['vat_payable']>0 ? '#b91c1c' : '#374151'); ?>">
                <?php echo e(number_format($m['vat_payable'],2)); ?>

            </span>
        </div>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        <div class="fr-vat-row" style="font-weight:700;color:#0f172a;border-top:2px solid #e2e8f0;padding-top:.5rem">
            <span>TOTAL</span>
            <span><?php echo e(number_format($d['annual_output'],2)); ?></span>
            <span><?php echo e(number_format($d['annual_input'],2)); ?></span>
            <span style="color:#b91c1c"><?php echo e(number_format($d['annual_payable'],2)); ?></span>
        </div>
    </div>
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
<?php /**PATH C:\Users\IN-TECH\Desktop\Printing_House_Management\phms\resources\views/filament/pages/financial-reports.blade.php ENDPATH**/ ?>