<?php

namespace App\Filament\Resources\Quotations\Pages;

use App\Filament\Resources\Quotations\QuotationResource;
use App\Models\QuotationItem;
use App\Models\Service;
use App\Services\NumberSequenceService;
use Filament\Resources\Pages\CreateRecord;

class CreateQuotation extends CreateRecord
{
    protected static string $resource = QuotationResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['number'] = NumberSequenceService::next('quotation', 'QTN-');
        $data['status'] = 'draft';
        $data['created_by'] = auth()->id();
        unset($data['items']);

        return $data;
    }

    /** Build quotation items from the repeater, computing each price snapshot. */
    protected function afterCreate(): void
    {
        $items = $this->form->getRawState()['items'] ?? [];

        foreach ($items as $line) {
            $service = Service::find($line['service_id'] ?? null);
            if (! $service) {
                continue;
            }

            $spec = collect($line)
                ->only(['quantity', 'width', 'height', 'length', 'weight', 'pages', 'sides', 'manual_price'])
                ->filter(fn ($v) => $v !== null && $v !== '')
                ->map(fn ($v) => is_numeric($v) ? (float) $v : $v)
                ->all();

            QuotationItem::buildFor($this->record, $service, $spec, [
                'quantity' => $line['quantity'] ?? null,
                'discount_percent' => (float) ($line['discount_percent'] ?? 0),
                'tax_percent' => (float) ($line['tax_percent'] ?? 0),
                'urgent' => (bool) ($line['urgent'] ?? false),
                'manual_price' => $line['manual_price'] ?? null,
            ]);
        }

        $this->record->recalculate();
        $this->record->refresh();
    }
}
