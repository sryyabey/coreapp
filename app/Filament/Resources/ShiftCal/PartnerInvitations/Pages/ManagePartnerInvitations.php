<?php

namespace App\Filament\Resources\ShiftCal\PartnerInvitations\Pages;

use App\Filament\Resources\ShiftCal\PartnerInvitations\PartnerInvitationResource;
use Filament\Resources\Pages\ManageRecords;

class ManagePartnerInvitations extends ManageRecords
{
    protected static string $resource = PartnerInvitationResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
