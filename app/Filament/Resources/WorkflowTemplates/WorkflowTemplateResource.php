<?php

namespace App\Filament\Resources\WorkflowTemplates;

use App\Filament\Resources\WorkflowTemplates\Pages\CreateWorkflowTemplate;
use App\Filament\Resources\WorkflowTemplates\Pages\EditWorkflowTemplate;
use App\Filament\Resources\WorkflowTemplates\Pages\ListWorkflowTemplates;
use App\Filament\Resources\WorkflowTemplates\Schemas\WorkflowTemplateForm;
use App\Filament\Resources\WorkflowTemplates\Tables\WorkflowTemplatesTable;
use App\Models\WorkflowTemplate;
use BackedEnum;
use App\Filament\Resources\PhmsResource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class WorkflowTemplateResource extends PhmsResource
{
    protected static ?string $model = WorkflowTemplate::class;

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;


    protected static string|\UnitEnum|null $navigationGroup = 'Catalogue';

    public static function canViewAny(): bool
    {
        // Catalogue is visible to Super Admin even without a press context
        // so they can set up services before entering a press
        $user = auth()->user();
        if ($user?->isSuperAdmin()) return true;
        // Block super admin without press for non-catalogue resources (handled by parent)
        if (parent::superAdminNeedsPress()) return false;
        return $user?->can('services.view') ?? false;
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->can('services.manage') ?? false;
    }

    public static function canEdit(\Illuminate\Database\Eloquent\Model $record): bool
    {
        return auth()->user()?->can('services.manage') ?? false;
    }

    public static function canDelete(\Illuminate\Database\Eloquent\Model $record): bool
    {
        return auth()->user()?->can('services.manage') ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return WorkflowTemplateForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return WorkflowTemplatesTable::configure($table);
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
            'index' => ListWorkflowTemplates::route('/'),
            'create' => CreateWorkflowTemplate::route('/create'),
            'edit' => EditWorkflowTemplate::route('/{record}/edit'),
        ];
    }
}




