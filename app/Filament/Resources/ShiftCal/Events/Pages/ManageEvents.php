<?php

namespace App\Filament\Resources\ShiftCal\Events\Pages;

use App\Filament\Resources\ShiftCal\Events\EventResource;
use Filament\Resources\Pages\ManageRecords;

class ManageEvents extends ManageRecords
{
    protected static string $resource = EventResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
