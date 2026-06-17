<?php

namespace App\Filament\Resources\AuditFindings\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class AuditFindingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('finding_code')
                    ->required(),
                TextInput::make('title')
                    ->required(),
                Textarea::make('description')
                    ->required()
                    ->columnSpanFull(),
                Select::make('severity')
                    ->options(['Low' => 'Low', 'Medium' => 'Medium', 'High' => 'High', 'Critical' => 'Critical'])
                    ->required(),
                Select::make('status')
                    ->options(['Open' => 'Open', 'In Progress' => 'In progress', 'Closed' => 'Closed'])
                    ->required(),
                TextInput::make('auditor')
                    ->required(),
                DatePicker::make('audit_date')
                    ->required(),
            ]);
    }
}
