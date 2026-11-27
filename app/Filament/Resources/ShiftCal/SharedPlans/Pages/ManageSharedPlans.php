<?php

namespace App\Filament\Resources\ShiftCal\SharedPlans\Pages;

use App\Filament\Resources\ShiftCal\SharedPlans\SharedPlanResource;
use Filament\Resources\Pages\ManageRecords;

class ManageSharedPlans extends ManageRecords
{
    protected static string $resource = SharedPlanResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
