<?php

namespace App\Filament\Resources\CashAccounts;

use App\Filament\Resources\CashAccounts\Pages\CreateCashAccount;
use App\Filament\Resources\CashAccounts\Pages\EditCashAccount;
use App\Filament\Resources\CashAccounts\Pages\ListCashAccounts;
use App\Filament\Resources\CashAccounts\Schemas\CashAccountForm;
use App\Filament\Resources\CashAccounts\Tables\CashAccountsTable;
use App\Models\CashAccount;
use BackedEnum;
use App\Filament\Resources\PhmsResource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class CashAccountResource extends PhmsResource
{
    protected static ?string $model = CashAccount::class;

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;


    protected static string|\UnitEnum|null $navigationGroup = 'Finance';

    public static function canViewAny(): bool
    {
        return auth()->user()?->can('finance.view') ?? false;
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->can('finance.view') ?? false;
    }

    public static function canEdit(\Illuminate\Database\Eloquent\Model $record): bool
    {
        return auth()->user()?->can('finance.view') ?? false;
    }

    public static function canDelete(\Illuminate\Database\Eloquent\Model $record): bool
    {
        return auth()->user()?->can('finance.view') ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return CashAccountForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CashAccountsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCashAccounts::route('/'),
            'create' => CreateCashAccount::route('/create'),
            'edit' => EditCashAccount::route('/{record}/edit'),
        ];
    }
}



