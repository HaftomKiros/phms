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

<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($this->result): ?>
<?php $r = $this->result ?>
<div class="pc-result">
    <h3>Payroll Calculation Result</h3>
    <div class="pc-row"><span>Basic Salary</span><span><?php echo e(number_format($r['basic_salary'],2)); ?> ETB</span></div>
    <div class="pc-row"><span>Transport Allowance</span><span><?php echo e(number_format($r['transport_allowance'],2)); ?> ETB</span></div>
    <div class="pc-row"><span>Housing Allowance</span><span><?php echo e(number_format($r['housing_allowance'],2)); ?> ETB</span></div>
    <div class="pc-row"><span>Other Allowance</span><span><?php echo e(number_format($r['other_allowance'],2)); ?> ETB</span></div>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($r['overtime_pay']>0): ?><div class="pc-row"><span>Overtime Pay</span><span><?php echo e(number_format($r['overtime_pay'],2)); ?> ETB</span></div><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($r['bonus']>0): ?><div class="pc-row"><span>Bonus</span><span><?php echo e(number_format($r['bonus'],2)); ?> ETB</span></div><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <div class="pc-row total"><span>Gross Salary</span><span><?php echo e(number_format($r['gross_salary'],2)); ?> ETB</span></div>

    <div class="pc-row" style="margin-top:.75rem;color:#64748b;font-size:.78rem"><span>Taxable Income (after ETB 2,200 transport exemption)</span><span><?php echo e(number_format($r['taxable_income'],2)); ?> ETB</span></div>

    <div class="pc-row deduct"><span>(-) Income Tax (ERCA)</span><span><?php echo e(number_format($r['income_tax'],2)); ?> ETB</span></div>
    <div class="pc-row deduct"><span>(-) Employee Pension (7%)</span><span><?php echo e(number_format($r['employee_pension'],2)); ?> ETB</span></div>
    <div class="pc-row" style="color:#64748b;font-size:.78rem"><span>Employer Pension (11%) — company cost</span><span><?php echo e(number_format($r['employer_pension'],2)); ?> ETB</span></div>

    <div class="pc-row net"><span>NET PAY (Employee receives)</span><span><?php echo e(number_format($r['net_pay'],2)); ?> ETB</span></div>

    <div class="pc-note">
        ⚠ Total cost to company = Gross + Employer Pension =
        <strong><?php echo e(number_format($r['gross_salary'] + $r['employer_pension'],2)); ?> ETB</strong><br>
        Income tax and employee pension are deducted from employee's salary.<br>
        Employer pension is an additional cost paid by the company to PSERA.
    </div>
</div>


<div class="pc-bands">
    <h4>Ethiopian Income Tax Bands Reference</h4>
    <div class="pc-band pc-band-head"><span>Income Range (ETB)</span><span>Tax Rate</span><span>Deductible</span></div>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = \App\Services\PayrollService::DEFAULT_BANDS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$from,$to,$rate,$ded]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
    <?php $active = $r['taxable_income'] >= $from && ($to===null || $r['taxable_income'] <= $to) ?>
    <div class="pc-band <?php echo e($active ? 'active' : ''); ?>">
        <span><?php echo e(number_format($from)); ?> – <?php echo e($to ? number_format($to) : '∞'); ?></span>
        <span><?php echo e($rate); ?>%</span>
        <span><?php echo e(number_format($ded,2)); ?></span>
    </div>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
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
<?php /**PATH C:\Users\IN-TECH\Desktop\Printing_House_Management\phms\resources\views/filament/pages/payroll-calculator.blade.php ENDPATH**/ ?>