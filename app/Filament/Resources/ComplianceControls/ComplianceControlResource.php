<?php

namespace App\Filament\Resources\ComplianceControls;

use App\Filament\Resources\ComplianceControls\Pages\CreateComplianceControl;
use App\Filament\Resources\ComplianceControls\Pages\EditComplianceControl;
use App\Filament\Resources\ComplianceControls\Pages\ListComplianceControls;
use App\Filament\Resources\ComplianceControls\Pages\ViewComplianceControl;
use App\Filament\Resources\ComplianceControls\Schemas\ComplianceControlForm;
use App\Filament\Resources\ComplianceControls\Schemas\ComplianceControlInfolist;
use App\Filament\Resources\ComplianceControls\Tables\ComplianceControlsTable;
use App\Models\ComplianceControl;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ComplianceControlResource extends Resource
{
    protected static ?string $model = ComplianceControl::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'control_name';

    public static function form(Schema $schema): Schema
    {
        return ComplianceControlForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return ComplianceControlInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ComplianceControlsTable::configure($table);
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
            'index' => ListComplianceControls::route('/'),
            'create' => CreateComplianceControl::route('/create'),
            'view' => ViewComplianceControl::route('/{record}'),
            'edit' => EditComplianceControl::route('/{record}/edit'),
        ];
    }
}
