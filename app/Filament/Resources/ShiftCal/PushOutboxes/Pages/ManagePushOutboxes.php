<?php

namespace App\Filament\Resources\ShiftCal\PushOutboxes\Pages;

use App\Filament\Resources\ShiftCal\PushOutboxes\PushOutboxResource;
use Filament\Resources\Pages\ManageRecords;

class ManagePushOutboxes extends ManageRecords
{
    protected static string $resource = PushOutboxResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
