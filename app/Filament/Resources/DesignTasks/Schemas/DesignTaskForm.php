<?php

namespace App\Filament\Resources\DesignTasks\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class DesignTaskForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('order_item_id')
                    ->required()
                    ->numeric(),
                TextInput::make('title')
                    ->required(),
                Textarea::make('brief')
                    ->default(null)
                    ->columnSpanFull(),
                TextInput::make('status')
                    ->required()
                    ->default('waiting'),
                TextInput::make('revision_count')
                    ->required()
                    ->numeric()
                    ->default(0),
                DatePicker::make('due_date'),
                TextInput::make('priority')
                    ->required()
                    ->default('normal'),
            ]);
    }
}
