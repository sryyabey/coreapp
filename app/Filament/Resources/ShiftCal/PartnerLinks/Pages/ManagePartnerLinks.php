<?php

namespace App\Filament\Resources\ShiftCal\PartnerLinks\Pages;

use App\Filament\Resources\ShiftCal\PartnerLinks\PartnerLinkResource;
use Filament\Resources\Pages\ManageRecords;

class ManagePartnerLinks extends ManageRecords
{
    protected static string $resource = PartnerLinkResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
