<?php

namespace App\Filament\Resources\ShiftCal\CloudBackups\Pages;

use App\Filament\Resources\ShiftCal\CloudBackups\CloudBackupResource;
use Filament\Resources\Pages\ManageRecords;

class ManageCloudBackups extends ManageRecords
{
    protected static string $resource = CloudBackupResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
