<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

use App\Models\AuditFinding;
use App\Models\ComplianceControl;
use App\Models\CorrectiveAction;
use App\Models\Evidence;

class AuditStats extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [

            Stat::make(
                'Total Findings',
                AuditFinding::count()
            )
            ->description('All audit findings')
            ->descriptionIcon('heroicon-m-document-magnifying-glass'),

            Stat::make(
                'Open Findings',
                AuditFinding::where(
                    'status',
                    'Open'
                )->count()
            )
            ->description('Require action')
            ->descriptionIcon('heroicon-m-exclamation-triangle'),

            Stat::make(
                'Compliance Controls',
                ComplianceControl::count()
            )
            ->description('ISO 27001 controls')
            ->descriptionIcon('heroicon-m-shield-check'),

            Stat::make(
                'Corrective Actions',
                CorrectiveAction::count()
            )
            ->description('Improvement actions')
            ->descriptionIcon('heroicon-m-wrench-screwdriver'),

            Stat::make(
                'Evidence Records',
                Evidence::count()
            )
            ->description('Supporting documents')
            ->descriptionIcon('heroicon-m-folder'),

        ];
    }
}