<?php

namespace App\Filament\Resources\WastageRecords;

use App\Filament\Resources\WastageRecords\Pages\CreateWastageRecord;
use App\Filament\Resources\WastageRecords\Pages\EditWastageRecord;
use App\Filament\Resources\WastageRecords\Pages\ListWastageRecords;
use App\Filament\Resources\WastageRecords\Schemas\WastageRecordForm;
use App\Filament\Resources\WastageRecords\Tables\WastageRecordsTable;
use App\Models\WastageRecord;
use BackedEnum;
use App\Filament\Resources\PhmsResource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class WastageRecordResource extends PhmsResource
{
    protected static ?string $model = WastageRecord::class;

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;


    protected static string|\UnitEnum|null $navigationGroup = 'Production';

    public static function canViewAny(): bool
    {
        return auth()->user()?->can('wastage.view') ?? false;
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->can('wastage.record') ?? false;
    }

    public static function canEdit(\Illuminate\Database\Eloquent\Model $record): bool
    {
        return auth()->user()?->can('wastage.record') ?? false;
    }

    public static function canDelete(\Illuminate\Database\Eloquent\Model $record): bool
    {
        return auth()->user()?->can('wastage.record') ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return WastageRecordForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return WastageRecordsTable::configure($table);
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
            'index' => ListWastageRecords::route('/'),
            'create' => CreateWastageRecord::route('/create'),
            'edit' => EditWastageRecord::route('/{record}/edit'),
        ];
    }
}



