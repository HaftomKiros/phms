<?php

namespace App\Filament\Resources\ProductionJobs;

use App\Filament\Resources\ProductionJobs\Pages\CreateProductionJob;
use App\Filament\Resources\ProductionJobs\Pages\EditProductionJob;
use App\Filament\Resources\ProductionJobs\Pages\ListProductionJobs;
use App\Filament\Resources\ProductionJobs\Schemas\ProductionJobForm;
use App\Filament\Resources\ProductionJobs\Tables\ProductionJobsTable;
use App\Models\ProductionJob;
use BackedEnum;
use App\Filament\Resources\PhmsResource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ProductionJobResource extends PhmsResource
{
    protected static ?string $model = ProductionJob::class;

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;


    protected static string|\UnitEnum|null $navigationGroup = 'Production';

    public static function canViewAny(): bool
    {
        return auth()->user()?->can('production.view') ?? false;
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->can('production.schedule') ?? false;
    }

    public static function canEdit(\Illuminate\Database\Eloquent\Model $record): bool
    {
        return auth()->user()?->can('production.update') ?? false;
    }

    public static function canDelete(\Illuminate\Database\Eloquent\Model $record): bool
    {
        return auth()->user()?->can('production.update') ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return ProductionJobForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ProductionJobsTable::configure($table);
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
            'index' => ListProductionJobs::route('/'),
            'create' => CreateProductionJob::route('/create'),
            'edit' => EditProductionJob::route('/{record}/edit'),
        ];
    }
}



