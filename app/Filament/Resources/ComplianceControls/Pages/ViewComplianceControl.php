<?php

namespace App\Filament\Resources\ComplianceControls\Pages;

use App\Filament\Resources\ComplianceControls\ComplianceControlResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewComplianceControl extends ViewRecord
{
    protected static string $resource = ComplianceControlResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
