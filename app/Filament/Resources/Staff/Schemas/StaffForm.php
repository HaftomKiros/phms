<?php

namespace App\Filament\Resources\Staff\Schemas;

use App\Models\Branch;
use App\Support\PermissionCatalog;
use App\Support\TenantContext;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class StaffForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')->required()->maxLength(255),
                TextInput::make('email')->email()->required()->maxLength(255)->unique(ignoreRecord: true),
                TextInput::make('password')
                    ->password()
                    ->revealable()
                    ->dehydrated(fn (?string $state) => filled($state))
                    ->required(fn (string $operation) => $operation === 'create'),
                Select::make('role')
                    ->label('Role in this press')
                    ->options(PermissionCatalog::ROLE_LABELS)
                    ->required()
                    ->default('operator')
                    ->disabled(fn () => TenantContext::membership()?->user_id === auth()->id()),
                Select::make('branch_id')
                    ->label('Branch')
                    ->options(fn () => Branch::query()->pluck('name', 'id')),
            ])
            ->columns(2);
    }
}
