<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Quotation;
use App\Models\Service;
use App\Support\TenantContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class QuotationApiController
{
    private function pid(): int { return TenantContext::id() ?? abort(401); }

    private function assertOwnership(Quotation $quotation): void
    {
        abort_unless((int) $quotation->printing_press_id === $this->pid(), 404);
    }

    public function index()
    {
        abort_unless(auth()->user()->can('quotations.view'), 403);

        return response()->json([
            'data' => Quotation::withoutGlobalScope('press')
                ->where('printing_press_id', $this->pid())
                ->with('customer:id,name,phone', 'items')
                ->latest()->paginate(25),
        ]);
    }

    public function store(Request $request)
    {
        abort_unless(auth()->user()->can('quotations.create'), 403);

        $pid  = $this->pid();

        $data = $request->validate([
            'customer_id'               => ['required', 'integer', 'exists:customers,id'],
            'branch_id'                 => ['nullable', 'integer', 'exists:branches,id'],
            'valid_until'               => ['nullable', 'date'],
            'notes'                     => ['nullable', 'string'],
            'items'                     => ['required', 'array', 'min:1'],
            'items.*.service_id'        => ['required', 'integer', 'exists:services,id'],
            'items.*.specification'     => ['required', 'array'],
            'items.*.quantity'          => ['nullable', 'numeric', 'min:0'],
            'items.*.discount_percent'  => ['nullable', 'numeric', 'min:0', 'max:100'],
            'items.*.tax_percent'       => ['nullable', 'numeric', 'min:0', 'max:100'],
            'items.*.urgent'            => ['boolean'],
        ]);

        // Verify customer belongs to this press
        abort_unless(
            \App\Models\Customer::withoutGlobalScope('press')
                ->where('printing_press_id', $pid)
                ->where('id', $data['customer_id'])
                ->exists(),
            404,
            'Customer not found in this press.'
        );

        $quotation = DB::transaction(function () use ($data, $pid) {
            $quotation = Quotation::create([
                'printing_press_id' => $pid,
                'customer_id'       => $data['customer_id'],
                'branch_id'         => $data['branch_id'] ?? null,
                'number'            => \App\Services\NumberSequenceService::next('quotation', 'QTN-'),
                'status'            => 'draft',
                'valid_until'       => $data['valid_until'] ?? now()->addDays(15)->toDateString(),
                'notes'             => $data['notes'] ?? null,
                'created_by'        => auth()->id(),
            ]);

            foreach ($data['items'] as $line) {
                // Verify service belongs to this press
                $service = Service::withoutGlobalScope('press')
                    ->where('printing_press_id', $pid)
                    ->findOrFail($line['service_id']);

                \App\Models\QuotationItem::buildFor($quotation, $service, $line['specification'], [
                    'quantity'         => $line['quantity'] ?? null,
                    'discount_percent' => $line['discount_percent'] ?? 0,
                    'tax_percent'      => $line['tax_percent'] ?? 0,
                    'urgent'           => $line['urgent'] ?? false,
                ]);
            }

            $quotation->recalculate();

            return $quotation->fresh('items');
        });

        return response()->json(['data' => $quotation], 201);
    }

    public function show(Quotation $quotation)
    {
        abort_unless(auth()->user()->can('quotations.view'), 403);
        $this->assertOwnership($quotation);

        return response()->json([
            'data' => $quotation->load('customer', 'items.service:id,name,code,pricing_method'),
        ]);
    }

    public function convert(Quotation $quotation)
    {
        abort_unless(auth()->user()->can('quotations.approve'), 403);
        $this->assertOwnership($quotation);

        $quotation->update(['status' => 'accepted']);
        $order = $quotation->convertToOrder();

        return response()->json(['data' => $order->load('items', 'customer:id,name')], 201);
    }
}
