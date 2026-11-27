<?php

namespace App\Filament\Resources\ShiftCal\WageSettings\Pages;

use App\Filament\Resources\ShiftCal\WageSettings\WageSettingResource;
use Filament\Resources\Pages\ManageRecords;

class ManageWageSettings extends ManageRecords
{
    protected static string $resource = WageSettingResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
