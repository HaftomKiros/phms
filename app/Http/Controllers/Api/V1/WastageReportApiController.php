<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\ProductionJob;
use App\Models\WastageRecord;
use App\Services\WastageService;
use App\Support\TenantContext;

class WastageReportApiController
{
    public function __invoke()
    {
        abort_unless(auth()->user()->can('wastage.view'), 403);

        $pid = TenantContext::id();

        // All queries explicitly scoped to the active press
        $records = WastageRecord::withoutGlobalScope('press')
            ->where('printing_press_id', $pid)
            ->with('job:id,number', 'item:id,sku,name')
            ->latest()->limit(200)->get();

        $byReason = WastageRecord::withoutGlobalScope('press')
            ->where('printing_press_id', $pid)
            ->selectRaw('reason_code, count(*) as occurrences, sum(wasted_quantity) as quantity, sum(wastage_cost) as cost')
            ->groupBy('reason_code')
            ->get();

        $totalCost = (float) WastageRecord::withoutGlobalScope('press')
            ->where('printing_press_id', $pid)
            ->sum('wastage_cost');

        $jobReconciliation = ProductionJob::withoutGlobalScope('press')
            ->where('printing_press_id', $pid)
            ->with('wastageRecords')
            ->get()
            ->map(fn ($job) => ['job' => $job->number] + WastageService::reconciliation($job))
            ->values();

        return response()->json([
            'data' => [
                'records'           => $records,
                'by_reason'         => $byReason,
                'total_wastage_cost' => $totalCost,
                'jobs'              => $jobReconciliation,
                'formula'           => 'wastage % = wasted quantity / total material input x 100',
            ],
        ]);
    }
}
