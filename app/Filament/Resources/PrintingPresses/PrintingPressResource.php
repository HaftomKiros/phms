<?php

namespace App\Filament\Resources\PrintingPresses;

use App\Filament\Resources\PrintingPresses\Pages\CreatePrintingPress;
use App\Filament\Resources\PrintingPresses\Pages\EditPrintingPress;
use App\Filament\Resources\PrintingPresses\Pages\ListPrintingPresses;
use App\Filament\Resources\PrintingPresses\Schemas\PrintingPressForm;
use App\Filament\Resources\PrintingPresses\Tables\PrintingPressesTable;
use App\Models\PrintingPress;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PrintingPressResource extends Resource
{
    protected static ?string $model = PrintingPress::class;

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;


    protected static string|\UnitEnum|null $navigationGroup = 'Platform';

    public static function canViewAny(): bool
    {
        return auth()->user()?->can('presses.view') ?? false;
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->can('presses.manage') ?? false;
    }

    public static function canEdit(\Illuminate\Database\Eloquent\Model $record): bool
    {
        return auth()->user()?->can('presses.manage') ?? false;
    }

    public static function canDelete(\Illuminate\Database\Eloquent\Model $record): bool
    {
        return auth()->user()?->can('presses.manage') ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return PrintingPressForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PrintingPressesTable::configure($table);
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
            'index' => ListPrintingPresses::route('/'),
            'create' => CreatePrintingPress::route('/create'),
            'edit' => EditPrintingPress::route('/{record}/edit'),
        ];
    }
}



