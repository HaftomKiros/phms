<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\InventoryItem;
use App\Models\ProductionJob;
use App\Models\ProductionStage;
use App\Models\Warehouse;
use App\Services\StockService;
use App\Services\WastageService;
use App\Support\TenantContext;
use Illuminate\Http\Request;

class ProductionJobApiController
{
    private function pid(): int { return TenantContext::id() ?? abort(401); }

    private function assertJobOwnership(ProductionJob $job): void
    {
        abort_unless((int) $job->printing_press_id === $this->pid(), 404);
    }

    private function item(int $id): InventoryItem
    {
        return InventoryItem::withoutGlobalScope('press')
            ->where('printing_press_id', $this->pid())
            ->findOrFail($id);
    }

    private function warehouse(int $id): Warehouse
    {
        return Warehouse::withoutGlobalScope('press')
            ->where('printing_press_id', $this->pid())
            ->findOrFail($id);
    }

    public function index()
    {
        abort_unless(auth()->user()->can('production.view'), 403);

        return response()->json([
            'data' => ProductionJob::withoutGlobalScope('press')
                ->where('printing_press_id', $this->pid())
                ->with('orderItem.service:id,name', 'stages')
                ->latest()->paginate(25),
        ]);
    }

    public function completeStage(Request $request, ProductionJob $job, ProductionStage $stage)
    {
        abort_unless(auth()->user()->can('production.complete'), 403);
        $this->assertJobOwnership($job);
        abort_unless($stage->production_job_id === $job->id, 404);

        $data = $request->validate([
            'good_quantity'     => ['nullable', 'numeric', 'min:0'],
            'rejected_quantity' => ['nullable', 'numeric', 'min:0'],
            'reason'            => ['nullable', 'string'],
        ]);

        if ($good = $data['good_quantity'] ?? null) {
            $job->recordOutput((float) $good, (float) ($data['rejected_quantity'] ?? 0));
            $stage->update(['output_quantity' => $good]);
        }

        if ($job->status === 'pending') {
            $job->start();
        }

        $stage->transition('completed', $data['reason'] ?? null);

        return response()->json(['data' => $job->fresh('stages')]);
    }

    public function consumption(Request $request, ProductionJob $job)
    {
        abort_unless(auth()->user()->can('production.update'), 403);
        $this->assertJobOwnership($job);

        $data = $request->validate([
            'inventory_item_id' => ['required', 'integer'],
            'warehouse_id'      => ['required', 'integer'],
            'quantity'          => ['required', 'numeric', 'gt:0'],
            'note'              => ['nullable', 'string'],
        ]);

        $movement = StockService::postMovement(
            item:     $this->item($data['inventory_item_id']),
            type:     'consumption',
            quantity: (float) $data['quantity'],
            from:     $this->warehouse($data['warehouse_id']),
            source:   $job,
            note:     $data['note'] ?? ('Consumption for job '.$job->number),
        );

        return response()->json(['data' => $movement], 201);
    }

    public function wastage(Request $request, ProductionJob $job)
    {
        abort_unless(auth()->user()->can('wastage.record'), 403);
        $this->assertJobOwnership($job);

        $data = $request->validate([
            'wasted_quantity'    => ['required', 'numeric', 'gt:0'],
            'unit'               => ['required', 'string', 'max:20'],
            'category'           => ['nullable', 'in:normal,abnormal'],
            'inventory_item_id'  => ['nullable', 'integer'],
            'warehouse_id'       => ['nullable', 'integer'],
            'production_stage_id'=> ['nullable', 'integer', 'exists:production_stages,id'],
            'reason_code'        => ['nullable', 'string', 'max:60'],
            'notes'              => ['nullable', 'string'],
            'expected_wastage'   => ['nullable', 'numeric', 'min:0'],
        ]);

        $record = WastageService::record(
            job:              $job,
            wastedQuantity:   (float) $data['wasted_quantity'],
            unit:             $data['unit'],
            category:         $data['category'] ?? 'abnormal',
            stage:            isset($data['production_stage_id']) ? ProductionStage::find($data['production_stage_id']) : null,
            item:             isset($data['inventory_item_id']) ? $this->item($data['inventory_item_id']) : null,
            warehouse:        isset($data['warehouse_id']) ? $this->warehouse($data['warehouse_id']) : null,
            reasonCode:       $data['reason_code'] ?? null,
            notes:            $data['notes'] ?? null,
            expectedWastage:  (float) ($data['expected_wastage'] ?? 0),
        );

        return response()->json(['data' => $record], 201);
    }
}
