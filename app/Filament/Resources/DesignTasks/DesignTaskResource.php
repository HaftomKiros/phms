<?php

namespace App\Filament\Resources\DesignTasks;

use App\Filament\Resources\DesignTasks\Pages\CreateDesignTask;
use App\Filament\Resources\DesignTasks\Pages\EditDesignTask;
use App\Filament\Resources\DesignTasks\Pages\ListDesignTasks;
use App\Filament\Resources\DesignTasks\Schemas\DesignTaskForm;
use App\Filament\Resources\DesignTasks\Tables\DesignTasksTable;
use App\Models\DesignTask;
use BackedEnum;
use App\Filament\Resources\PhmsResource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class DesignTaskResource extends PhmsResource
{
    protected static ?string $model = DesignTask::class;

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;


    protected static string|\UnitEnum|null $navigationGroup = 'Design';

    public static function canViewAny(): bool
    {
        return auth()->user()?->can('design.view') ?? false;
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->can('design.update') ?? false;
    }

    public static function canEdit(\Illuminate\Database\Eloquent\Model $record): bool
    {
        return auth()->user()?->can('design.update') ?? false;
    }

    public static function canDelete(\Illuminate\Database\Eloquent\Model $record): bool
    {
        return auth()->user()?->can('design.update') ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return DesignTaskForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DesignTasksTable::configure($table);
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
            'index' => ListDesignTasks::route('/'),
            'create' => CreateDesignTask::route('/create'),
            'edit' => EditDesignTask::route('/{record}/edit'),
        ];
    }
}



