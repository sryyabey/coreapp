<?php

namespace App\Filament\Resources\ShiftCal\PushDeliveries\Pages;

use App\Filament\Resources\ShiftCal\PushDeliveries\PushDeliveryResource;
use Filament\Resources\Pages\ManageRecords;

class ManagePushDeliveries extends ManageRecords
{
    protected static string $resource = PushDeliveryResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
