<?php

namespace App\Filament\Resources\ComplianceControls\Pages;

use App\Filament\Resources\ComplianceControls\ComplianceControlResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditComplianceControl extends EditRecord
{
    protected static string $resource = ComplianceControlResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
