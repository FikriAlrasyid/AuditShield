<?php

namespace App\Filament\Resources\ComplianceControls\Pages;

use App\Filament\Resources\ComplianceControls\ComplianceControlResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListComplianceControls extends ListRecords
{
    protected static string $resource = ComplianceControlResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
