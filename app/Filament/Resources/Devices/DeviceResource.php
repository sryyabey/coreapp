<?php

namespace App\Filament\Resources\Devices;

use App\Filament\Resources\Devices\Pages\ManageDevices;
use App\Filament\Resources\ShiftCalMonitorResource;
use App\Models\Device;
use UnitEnum;

class DeviceResource extends ShiftCalMonitorResource
{
    protected static ?string $model = Device::class;

    protected static string|UnitEnum|null $navigationGroup = 'Uygulamalar';

    protected static ?string $modelLabel = 'Cihaz';

    protected static ?string $pluralModelLabel = 'Kullanıcı Cihazları';

    protected static array $monitorFields = [
        'name' => 'Cihaz adı',
        'platform' => 'Platform',
        'last_seen_at' => 'Son kullanım',
        'revoked_at' => 'İptal zamanı',
    ];

    public static function getPages(): array
    {
        return ['index' => ManageDevices::route('/')];
    }
}
