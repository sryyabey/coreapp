<?php

namespace App\Filament\Resources\ShiftCal\PartnerLinks;

use App\Filament\Resources\ShiftCal\PartnerLinks\Pages\ManagePartnerLinks;
use App\Filament\Resources\ShiftCalMonitorResource;
use App\Models\ShiftCal\PartnerLink;

class PartnerLinkResource extends ShiftCalMonitorResource
{
    protected static ?string $model = PartnerLink::class;

    protected static ?string $pluralModelLabel = 'Partner Bağlantıları';

    protected static ?string $modelLabel = 'Partner Bağlantıları';

    protected static string $monitorUserRelation = 'user';

    protected static string $monitorAppRelation = 'app';

    protected static array $monitorFields = [
        'partner.email' => 'Partner e-postası',
        'connection_id' => 'Bağlantı kimliği',
    ];

    public static function getPages(): array
    {
        return ['index' => ManagePartnerLinks::route('/')];
    }
}
