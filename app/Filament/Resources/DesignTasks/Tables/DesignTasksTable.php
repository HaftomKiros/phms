<?php

namespace App\Filament\Resources\DesignTasks\Tables;

use App\Models\DesignFile;
use App\Models\DesignTask;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Storage;

class DesignTasksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->searchable(),
                TextColumn::make('orderItem.service.name')->label('Service'),
                TextColumn::make('orderItem.order.number')->label('Order'),
                TextColumn::make('status')->badge()
                    ->color(fn (string $state) => match ($state) {
                        'approved' => 'success',
                        'rejected', 'cancelled' => 'danger',
                        'revision_requested', 'customer_review' => 'warning',
                        default => 'gray',
                    }),
                TextColumn::make('revision_count')->label('Revisions'),
                TextColumn::make('due_date')->date(),
                TextColumn::make('approved')
                    ->badge()
                    ->state(fn (DesignTask $record) => $record->hasApprovedArtwork() ? 'approved artwork' : 'pending artwork')
                    ->color(fn (string $state) => str_contains($state, 'approved') ? 'success' : 'danger'),
            ])
            ->filters([
                \Filament\Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'waiting' => 'Waiting', 'assigned' => 'Assigned', 'in_design' => 'In design',
                        'internal_review' => 'Internal review', 'customer_review' => 'Customer review',
                        'revision_requested' => 'Revision requested', 'approved' => 'Approved',
                        'rejected' => 'Rejected', 'cancelled' => 'Cancelled',
                    ]),
            ])
            ->recordActions([
                EditAction::make(),

                Action::make('uploadArtwork')
                    ->label('Upload Version')
                    ->icon('heroicon-o-arrow-up-tray')
                    ->form([
                        FileUpload::make('file')
                            ->disk('private')
                            ->directory(fn () => 'designs/press-'.\App\Support\TenantContext::id())
                            ->acceptedFileTypes(['application/pdf', 'image/png', 'image/jpeg', 'image/svg+xml', 'image/tiff', 'application/postscript', 'application/illustrator', 'application/zip'])
                            ->maxSize(51200)
                            ->required(),
                        Textarea::make('description'),
                    ])
                    ->action(function (DesignTask $record, array $data) {
                        $file = $record->files()->first()
                            ?? DesignFile::create(['design_task_id' => $record->id, 'title' => $record->title]);

                        $file->refresh();

                        $path = Storage::disk('private')->path($data['file']);
                        $original = basename($data['file']);

                        $version = new \App\Models\DesignFileVersion([
                            'path' => $data['file'],
                            'original_name' => $original,
                            'mime_type' => mime_content_type($path) ?: null,
                            'size' => filesize($path) ?: 0,
                            'checksum' => hash_file('sha256', $path) ?: null,
                            'description' => $data['description'] ?? null,
                            'uploaded_by' => auth()->id(),
                        ]);
                        $version->design_file_id = $file->id;
                        $file->addVersion($version);

                        $record->update(['status' => 'internal_review']);
                        Notification::make()->title('Version '.$version->version_no.' uploaded')->success()->send();
                    }),

                Action::make('approveArtwork')
                    ->label('Approve / Revise')
                    ->icon('heroicon-o-check-badge')
                    ->color('success')
                    ->visible(fn (DesignTask $record) => $record->files()->exists())
                    ->form([
                        Select::make('decision')->options([
                            'approved' => 'Approve this version',
                            'revision_requested' => 'Request revision',
                            'rejected' => 'Reject',
                        ])->required(),
                        Textarea::make('note'),
                    ])
                    ->action(function (DesignTask $record, array $data) {
                        $file = $record->files()->first();
                        $version = $file->latestVersion()->first()
                            ?? $file->versions()->first();
                        abort_unless((bool) $version, 422, 'No artwork version to approve.');

                        $file->recordApproval($version, $data['decision'], auth()->user(), $data['note'] ?? null);
                        Notification::make()->title('Approval recorded for version '.$version->version_no)->success()->send();
                    }),
            ]);
    }
}

