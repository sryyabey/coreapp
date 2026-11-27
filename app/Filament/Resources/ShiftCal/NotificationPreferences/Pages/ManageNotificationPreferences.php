<?php

namespace App\Filament\Resources\ShiftCal\NotificationPreferences\Pages;

use App\Filament\Resources\ShiftCal\NotificationPreferences\NotificationPreferenceResource;
use Filament\Resources\Pages\ManageRecords;

class ManageNotificationPreferences extends ManageRecords
{
    protected static string $resource = NotificationPreferenceResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
