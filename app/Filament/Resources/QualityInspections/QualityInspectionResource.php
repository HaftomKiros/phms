<?php

namespace App\Filament\Resources\QualityInspections;

use App\Filament\Resources\QualityInspections\Pages\CreateQualityInspection;
use App\Filament\Resources\QualityInspections\Pages\EditQualityInspection;
use App\Filament\Resources\QualityInspections\Pages\ListQualityInspections;
use App\Filament\Resources\QualityInspections\Schemas\QualityInspectionForm;
use App\Filament\Resources\QualityInspections\Tables\QualityInspectionsTable;
use App\Models\QualityInspection;
use BackedEnum;
use App\Filament\Resources\PhmsResource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class QualityInspectionResource extends PhmsResource
{
    protected static ?string $model = QualityInspection::class;

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;


    protected static string|\UnitEnum|null $navigationGroup = 'Production';

    public static function canViewAny(): bool
    {
        return auth()->user()?->can('quality.view') ?? false;
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->can('quality.inspect') ?? false;
    }

    public static function canEdit(\Illuminate\Database\Eloquent\Model $record): bool
    {
        return auth()->user()?->can('quality.inspect') ?? false;
    }

    public static function canDelete(\Illuminate\Database\Eloquent\Model $record): bool
    {
        return auth()->user()?->can('quality.inspect') ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return QualityInspectionForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return QualityInspectionsTable::configure($table);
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
            'index' => ListQualityInspections::route('/'),
            'create' => CreateQualityInspection::route('/create'),
            'edit' => EditQualityInspection::route('/{record}/edit'),
        ];
    }
}



