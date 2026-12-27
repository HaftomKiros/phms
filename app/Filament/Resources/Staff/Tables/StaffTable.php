<?php

namespace App\Filament\Resources\Staff\Tables;

use App\Models\User;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class StaffTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->query(
                User::query()
                    ->join('press_memberships', 'press_memberships.user_id', '=', 'users.id')
                    ->where('press_memberships.printing_press_id', \App\Support\TenantContext::id())
                    ->select('users.*', 'press_memberships.role as membership_role', 'press_memberships.branch_id as membership_branch_id')
            )
            ->columns([
                TextColumn::make('name')->searchable(),
                TextColumn::make('email')->searchable(),
                TextColumn::make('membership_role')
                    ->label('Role')
                    ->formatStateUsing(fn ($state) => \App\Support\PermissionCatalog::ROLE_LABELS[$state] ?? $state)
                    ->badge(),
                TextColumn::make('created_at')->dateTime()->sortable()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
