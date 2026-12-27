<?php

namespace App\Filament\Resources\Staff;

use App\Filament\Resources\PhmsResource;
use App\Models\User;
use BackedEnum;
use Filament\Resources\Resource;use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use App\Filament\Resources\Staff\Schemas\StaffForm;
use App\Filament\Resources\Staff\Tables\StaffTable;
use App\Filament\Resources\Staff\Pages\ListStaff;
use App\Filament\Resources\Staff\Pages\CreateStaff;
use App\Filament\Resources\Staff\Pages\EditStaff;

class StaffResource extends PhmsResource
{
    protected static ?string $model = User::class;

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedUsers;

    protected static string|\UnitEnum|null $navigationGroup = 'Settings';

    protected static ?string $navigationLabel = 'Staff';

    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        // Users are tenant members, not press-owned rows; scoping happens in the table query.
        return User::query();
    }

    public static function canViewAny(): bool
    {
        return auth()->user()?->can('staff.view') ?? false;
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->can('staff.manage') ?? false;
    }

    public static function canEdit(\Illuminate\Database\Eloquent\Model $record): bool
    {
        return auth()->user()?->can('staff.manage') ?? false;
    }

    public static function canDelete(\Illuminate\Database\Eloquent\Model $record): bool
    {
        return auth()->user()?->can('staff.manage') ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return StaffForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return StaffTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListStaff::route('/'),
            'create' => CreateStaff::route('/create'),
            'edit' => EditStaff::route('/{record}/edit'),
        ];
    }
}



