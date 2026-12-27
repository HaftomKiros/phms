<?php

namespace App\Filament\Resources\WastageRecords\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class WastageRecordsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('production_job_id')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('production_stage_id')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('inventory_item_id')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('reason_code')
                    ->searchable(),
                TextColumn::make('expected_wastage_quantity')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('wasted_quantity')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('unit')
                    ->searchable(),
                TextColumn::make('unit_cost')
                    ->money()
                    ->sortable(),
                TextColumn::make('wastage_cost')
                    ->money()
                    ->sortable(),
                TextColumn::make('category')
                    ->searchable(),
                TextColumn::make('recorded_by')
                    ->numeric()
                    ->sortable(),
                IconColumn::make('approved')
                    ->boolean(),
                TextColumn::make('approved_by')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('evidence_path')
                    ->searchable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
