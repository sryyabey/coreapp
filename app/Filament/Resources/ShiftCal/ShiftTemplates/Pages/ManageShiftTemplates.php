<?php

namespace App\Filament\Resources\ShiftCal\ShiftTemplates\Pages;

use App\Filament\Resources\ShiftCal\ShiftTemplates\ShiftTemplateResource;
use Filament\Resources\Pages\ManageRecords;

class ManageShiftTemplates extends ManageRecords
{
    protected static string $resource = ShiftTemplateResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
