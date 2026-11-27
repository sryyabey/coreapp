<?php

namespace App\Filament\Resources\ShiftCal\TemplateApplications\Pages;

use App\Filament\Resources\ShiftCal\TemplateApplications\TemplateApplicationResource;
use Filament\Resources\Pages\ManageRecords;

class ManageTemplateApplications extends ManageRecords
{
    protected static string $resource = TemplateApplicationResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
