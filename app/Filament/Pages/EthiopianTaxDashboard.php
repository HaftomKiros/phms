<?php

namespace App\Filament\Pages;

use App\Services\EthiopianTaxService;
use App\Support\TenantContext;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Cache;

class EthiopianTaxDashboard extends Page
{
    protected string $view = 'filament.pages.ethiopian-tax';
    protected static string|\BackedEnum|null $navigationIcon  = 'heroicon-o-building-library';
    protected static string|\UnitEnum|null   $navigationGroup = 'Finance';
    protected static ?string $navigationLabel = 'Ethiopian Tax & VAT';
    protected static ?int    $navigationSort  = 11;

    public string $activeTab = 'overview';
    public string $period    = '';
    public string $taxYear   = '';

    // Each section loaded independently and cached
    public ?array $profile  = null;
    public ?array $vat      = null;
    public ?array $wht      = null;
    public ?array $bit      = null;
    public ?array $calendar = null;

    private int $cacheTtl = 120; // seconds

    public function mount(): void
    {
        $this->resolveContext();
        $this->period  = now()->format('Y-m');
        $this->taxYear = now()->year.'/'.(now()->year + 1);
        // Load only what the active tab needs on initial mount
        $this->loadActiveTab();
    }

    /** Switch tabs instantly — data already loaded or loads lazily */
    public function switchTab(string $tab): void
    {
        $this->activeTab = $tab;
        $this->loadActiveTab();
    }

    /** Refresh all data for current filters (triggered by Refresh button) */
    public function refresh(): void
    {
        $pid = $this->pid();
        if (!$pid) return;
        // Bust cache for this press+period
        $this->bustCache($pid);
        $this->loadActiveTab();
    }

    /** Catch-all for any old Livewire method calls from cached browser state */
    public function __call($method, $params): mixed
    {
        // silently ignore stale method calls (loadVat, loadWht, etc.)
        return null;
    }

    /** Load only the section the user is looking at */
    private function loadActiveTab(): void
    {
        $pid = $this->pid();
        if (!$pid) return;

        // Profile is always needed (lightweight)
        if ($this->profile === null) {
            $this->profile = $this->cachedProfile($pid);
        }

        match ($this->activeTab) {
            'overview' => $this->loadOverview($pid),
            'vat'      => $this->loadVat($pid),
            'wht'      => $this->loadWht($pid),
            'bit'      => $this->loadBit($pid),
            'calendar' => $this->loadCalendar($pid),
            'profile'  => null, // profile already loaded
            default    => null,
        };
    }

    private function loadOverview(int $pid): void
    {
        // Overview needs vat + wht summary — load both lazily
        if ($this->vat === null)  $this->vat = $this->cachedVat($pid);
        if ($this->wht === null)  $this->wht = $this->cachedWht($pid);
        if ($this->bit === null)  $this->bit = $this->cachedBit($pid);
    }

    private function loadVat(int $pid): void
    {
        if ($this->vat === null) $this->vat = $this->cachedVat($pid);
    }

    private function loadWht(int $pid): void
    {
        if ($this->wht === null) $this->wht = $this->cachedWht($pid);
    }

    private function loadBit(int $pid): void
    {
        if ($this->bit === null) $this->bit = $this->cachedBit($pid);
    }

    private function loadCalendar(int $pid): void
    {
        if ($this->calendar === null) $this->calendar = $this->cachedCalendar($pid);
    }

    // ── Cached loaders ────────────────────────────────────────────────

    private function cachedProfile(int $pid): array
    {
        return Cache::remember("tax.profile.{$pid}", $this->cacheTtl, function () use ($pid) {
            EthiopianTaxService::seedDefaultRates($pid);
            return EthiopianTaxService::ensureProfile($pid)->toArray();
        });
    }

    private function cachedVat(int $pid): array
    {
        $key = "tax.vat.{$pid}.{$this->period}";
        return Cache::remember($key, $this->cacheTtl, fn() =>
            EthiopianTaxService::vatReturn($pid, $this->period)
        );
    }

    private function cachedWht(int $pid): array
    {
        $key = "tax.wht.{$pid}.{$this->period}";
        return Cache::remember($key, $this->cacheTtl, fn() =>
            EthiopianTaxService::whtSummary($pid, $this->period)
        );
    }

    private function cachedBit(int $pid): array
    {
        $key = "tax.bit.{$pid}.".str_replace('/', '-', $this->taxYear);
        return Cache::remember($key, $this->cacheTtl, fn() =>
            EthiopianTaxService::calculateBIT($pid, $this->taxYear)
        );
    }

    private function cachedCalendar(int $pid): array
    {
        $key = "tax.calendar.{$pid}.".now()->year;
        return Cache::remember($key, $this->cacheTtl, fn() =>
            EthiopianTaxService::taxCalendar($pid, now()->year)
        );
    }

    private function bustCache(int $pid): void
    {
        Cache::forget("tax.profile.{$pid}");
        Cache::forget("tax.vat.{$pid}.{$this->period}");
        Cache::forget("tax.wht.{$pid}.{$this->period}");
        Cache::forget("tax.bit.{$pid}.".str_replace('/', '-', $this->taxYear));
        Cache::forget("tax.calendar.{$pid}.".now()->year);
        // Reset loaded data so it re-fetches from DB
        $this->profile = $this->vat = $this->wht = $this->bit = $this->calendar = null;
    }

    private function resolveContext(): void
    {
        if (TenantContext::id() === null && ($u = auth()->user())) {
            TenantContext::resolveForSession($u);
        }
    }

    private function pid(): ?int
    {
        $this->resolveContext();
        return TenantContext::id();
    }

    public static function canAccess(): bool
    {
        $user = auth()->user();
        if (!$user) return false;
        if ($user->isSuperAdmin() && \App\Support\TenantContext::id() === null) return false;
        if (TenantContext::id() === null) TenantContext::resolveForSession($user);
        if ($user->isSuperAdmin()) return true;
        $role = TenantContext::membership()?->role;
        return in_array($role, ['owner','manager','accountant','cashier'], true);
    }
}
