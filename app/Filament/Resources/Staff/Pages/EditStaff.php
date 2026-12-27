<?php

namespace App\Filament\Resources\Staff\Pages;

use App\Filament\Resources\Staff\StaffResource;
use App\Models\PressMembership;
use App\Support\TenantContext;
use Filament\Resources\Pages\EditRecord;

class EditStaff extends EditRecord
{
    protected static string $resource = StaffResource::class;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $membership = PressMembership::where('user_id', $this->record->id)
            ->where('printing_press_id', TenantContext::id())
            ->first();

        $data['role'] = $membership?->role;
        $data['branch_id'] = $membership?->branch_id;

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        return collect($data)->only(['name', 'email', 'password'])->filter(fn ($v) => filled($v))->all();
    }

    protected function afterSave(): void
    {
        $state = $this->form->getRawState();

        PressMembership::where('user_id', $this->record->id)
            ->where('printing_press_id', TenantContext::id())
            ->update([
                'role' => $state['role'] ?? 'operator',
                'branch_id' => $state['branch_id'] ?? null,
            ]);
    }
}
