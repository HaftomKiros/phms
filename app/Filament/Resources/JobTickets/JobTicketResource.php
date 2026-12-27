<?php

namespace App\Filament\Resources\JobTickets;

use App\Filament\Resources\JobTickets\Pages\CreateJobTicket;
use App\Filament\Resources\JobTickets\Pages\EditJobTicket;
use App\Filament\Resources\JobTickets\Pages\ListJobTickets;
use App\Filament\Resources\JobTickets\Schemas\JobTicketForm;
use App\Filament\Resources\JobTickets\Tables\JobTicketsTable;
use App\Models\JobTicket;
use BackedEnum;
use App\Filament\Resources\PhmsResource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class JobTicketResource extends PhmsResource
{
    protected static ?string $model = JobTicket::class;

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;


    protected static string|\UnitEnum|null $navigationGroup = 'Sales';

    public static function canViewAny(): bool
    {
        return auth()->user()?->can('orders.view') ?? false;
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->can('orders.create') ?? false;
    }

    public static function canEdit(\Illuminate\Database\Eloquent\Model $record): bool
    {
        return auth()->user()?->can('orders.edit') ?? false;
    }

    public static function canDelete(\Illuminate\Database\Eloquent\Model $record): bool
    {
        return auth()->user()?->can('orders.edit') ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return JobTicketForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return JobTicketsTable::configure($table);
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
            'index' => ListJobTickets::route('/'),
            'create' => CreateJobTicket::route('/create'),
            'edit' => EditJobTicket::route('/{record}/edit'),
        ];
    }
}



