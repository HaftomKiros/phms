<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Service;
use App\Support\TenantContext;
use Illuminate\Http\Request;

class ServiceApiController
{
    private function pid(): int { return TenantContext::id() ?? abort(401); }

    public function index()
    {
        abort_unless(auth()->user()->can('services.view'), 403);

        return response()->json([
            'data' => Service::withoutGlobalScope('press')
                ->where('printing_press_id', $this->pid())
                ->with('category:id,name', 'fields:id,service_id,label,field_type,unit_id,required,display_order,options')
                ->where('active', true)
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function store(Request $request)
    {
        abort_unless(auth()->user()->can('services.manage'), 403);

        $data = $request->validate([
            'name'            => ['required', 'string', 'max:255'],
            'code'            => ['nullable', 'string', 'max:40'],
            'service_category_id' => ['nullable', 'integer', 'exists:service_categories,id'],
            'pricing_method'  => ['required', 'in:fixed,per_item,area,area_qty,length,weight,package,variant,page_side,setup_plus,manual'],
            'rate'            => ['required', 'numeric', 'min:0'],
            'setup_fee'       => ['nullable', 'numeric', 'min:0'],
            'minimum_charge'  => ['nullable', 'numeric', 'min:0'],
            'rush_fee'        => ['nullable', 'numeric', 'min:0'],
            'design_required' => ['boolean'],
            'approval_policy' => ['nullable', 'in:none,manager,customer,both'],
            'description'     => ['nullable', 'string'],
        ]);

        $data['printing_press_id'] = $this->pid();

        return response()->json(['data' => Service::create($data)], 201);
    }
}
