<?php

namespace App\Filament\Resources\ShiftCal\PartnerInvitations;

use App\Filament\Resources\ShiftCal\PartnerInvitations\Pages\ManagePartnerInvitations;
use App\Filament\Resources\ShiftCalMonitorResource;
use App\Models\ShiftCal\PartnerInvitation;

class PartnerInvitationResource extends ShiftCalMonitorResource
{
    protected static ?string $model = PartnerInvitation::class;

    protected static ?string $pluralModelLabel = 'Partner Davetleri';

    protected static ?string $modelLabel = 'Partner Davetleri';

    protected static string $monitorUserRelation = 'user';

    protected static string $monitorAppRelation = 'app';

    protected static array $monitorFields = [
        'expires_at' => 'Geçerlilik sonu',
    ];

    public static function getPages(): array
    {
        return ['index' => ManagePartnerInvitations::route('/')];
    }
}
