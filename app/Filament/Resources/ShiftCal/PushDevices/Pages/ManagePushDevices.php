<?php

namespace App\Filament\Resources\ShiftCal\PushDevices\Pages;

use App\Filament\Resources\ShiftCal\PushDevices\PushDeviceResource;
use Filament\Resources\Pages\ManageRecords;

class ManagePushDevices extends ManageRecords
{
    protected static string $resource = PushDeviceResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
