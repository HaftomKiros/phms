<?php

namespace App\Filament\Resources\PrintingPresses\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PrintingPressForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Press Name')
                    ->required()
                    ->maxLength(255)
                    ->placeholder('e.g. Addis Digital Print'),

                TextInput::make('slug')
                    ->label('URL Slug')
                    ->required()
                    ->alphaDash()
                    ->unique(ignoreRecord: true)
                    ->helperText('Lowercase letters, numbers and hyphens only')
                    ->placeholder('e.g. addis-digital'),

                TextInput::make('code')
                    ->label('Press Code')
                    ->maxLength(20)
                    ->placeholder('e.g. ADDIS'),

                Select::make('status')
                    ->label('Status')
                    ->options([
                        'pending'   => 'Pending Approval',
                        'active'    => 'Active',
                        'suspended' => 'Suspended',
                        'rejected'  => 'Rejected',
                    ])
                    ->default('pending')
                    ->required(),

                TextInput::make('contact_name')
                    ->label('Owner / Contact Name')
                    ->placeholder('e.g. Ato Kebede Alemu'),

                TextInput::make('phone')
                    ->tel()
                    ->placeholder('+251911000000'),

                TextInput::make('email')
                    ->email()
                    ->placeholder('info@pressname.com'),

                TextInput::make('address')
                    ->placeholder('Bole Road, Addis Ababa'),

                TextInput::make('registration_no')
                    ->label('Business Registration No.')
                    ->placeholder('e.g. 15/15/232152'),

                Select::make('currency')
                    ->options(['ETB' => 'ETB — Ethiopian Birr', 'USD' => 'USD', 'EUR' => 'EUR'])
                    ->default('ETB')
                    ->required(),

                Select::make('timezone')
                    ->options(['Africa/Addis_Ababa' => 'Africa/Addis Ababa (EAT +3)', 'UTC' => 'UTC'])
                    ->default('Africa/Addis_Ababa')
                    ->required(),
            ])
            ->columns(2);
    }
}
