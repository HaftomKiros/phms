<?php

namespace App\Filament\Resources\Staff\Pages;

use App\Filament\Resources\Staff\StaffResource;
use App\Models\PressMembership;
use App\Support\TenantContext;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class CreateStaff extends CreateRecord
{
    protected static string $resource = StaffResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        return collect($data)->only(['name', 'email', 'password'])->all();
    }

    protected function handleRecordCreation(array $data): Model
    {
        $role = $this->form->getRawState()['role'] ?? 'operator';
        $branchId = $this->form->getRawState()['branch_id'] ?? null;

        $user = User::create($data + ['password' => $data['password'] ?? 'password']);

        PressMembership::create([
            'user_id' => $user->id,
            'printing_press_id' => TenantContext::id(),
            'role' => $role,
            'branch_id' => $branchId,
            'is_default' => ! $user->pressMemberships()->where('printing_press_id', '!=', TenantContext::id())->exists(),
        ]);

        return $user;
    }
}
