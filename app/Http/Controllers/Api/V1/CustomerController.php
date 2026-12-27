<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Customer;
use App\Support\TenantContext;
use Illuminate\Http\Request;

class CustomerController
{
    private function pid(): int
    {
        return TenantContext::id() ?? abort(401);
    }

    private function scope()
    {
        return Customer::withoutGlobalScope('press')->where('printing_press_id', $this->pid());
    }

    private function assertOwnership(Customer $customer): void
    {
        abort_unless((int) $customer->printing_press_id === $this->pid(), 404);
    }

    public function index()
    {
        abort_unless(auth()->user()->can('customers.view'), 403);

        return response()->json([
            'data' => $this->scope()->with('contacts')->latest()->paginate(25),
        ]);
    }

    public function store(Request $request)
    {
        abort_unless(auth()->user()->can('customers.create'), 403);

        $data = $request->validate([
            'name'    => ['required', 'string', 'max:255'],
            'type'    => ['nullable', 'in:individual,organization'],
            'company' => ['nullable', 'string', 'max:255'],
            'phone'   => ['nullable', 'string', 'max:60'],
            'email'   => ['nullable', 'email'],
            'tax_id'  => ['nullable', 'string', 'max:60'],
            'address' => ['nullable', 'string'],
            'notes'   => ['nullable', 'string'],
        ]);

        // Generate code scoped to THIS press
        $pid  = $this->pid();
        $next = (int) Customer::withoutGlobalScope('press')->where('printing_press_id', $pid)->max('id') + 1;
        $data['code']               = 'CUST-'.str_pad((string) $next, 5, '0', STR_PAD_LEFT);
        $data['printing_press_id']  = $pid;

        return response()->json(['data' => Customer::create($data)], 201);
    }

    public function show(Customer $customer)
    {
        abort_unless(auth()->user()->can('customers.view'), 403);
        $this->assertOwnership($customer);

        $customer->load('contacts', 'orders', 'quotations');

        return response()->json(['data' => $customer]);
    }

    public function update(Request $request, Customer $customer)
    {
        abort_unless(auth()->user()->can('customers.edit'), 403);
        $this->assertOwnership($customer);

        $data = $request->validate([
            'name'    => ['sometimes', 'string', 'max:255'],
            'phone'   => ['nullable', 'string', 'max:60'],
            'email'   => ['nullable', 'email'],
            'address' => ['nullable', 'string'],
            'notes'   => ['nullable', 'string'],
        ]);

        $customer->update($data);

        return response()->json(['data' => $customer->fresh()]);
    }

    public function destroy(Customer $customer)
    {
        abort_unless(auth()->user()->can('customers.edit'), 403);
        $this->assertOwnership($customer);
        $customer->delete();

        return response()->json(['message' => 'Deleted.']);
    }
}
