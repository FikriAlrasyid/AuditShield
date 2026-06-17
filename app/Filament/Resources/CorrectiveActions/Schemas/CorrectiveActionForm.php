<?php

namespace App\Filament\Resources\CorrectiveActions\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class CorrectiveActionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('audit_finding_id')
                    ->required()
                    ->numeric(),
                TextInput::make('action')
                    ->required(),
                TextInput::make('assigned_to')
                    ->required(),
                DatePicker::make('target_date')
                    ->required(),
                Select::make('status')
                    ->options(['Open' => 'Open', 'In Progress' => 'In progress', 'Completed' => 'Completed'])
                    ->required(),
            ]);
    }
}
