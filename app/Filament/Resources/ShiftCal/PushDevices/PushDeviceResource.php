<?php

namespace App\Filament\Resources\ShiftCal\PushDevices;

use App\Filament\Resources\ShiftCal\PushDevices\Pages\ManagePushDevices;
use App\Filament\Resources\ShiftCalMonitorResource;
use App\Models\ShiftCal\PushDevice;

class PushDeviceResource extends ShiftCalMonitorResource
{
    protected static ?string $model = PushDevice::class;

    protected static ?string $pluralModelLabel = 'Bildirim Cihazları';

    protected static ?string $modelLabel = 'Bildirim Cihazları';

    protected static string $monitorUserRelation = 'user';

    protected static string $monitorAppRelation = 'app';

    protected static array $monitorFields = [
        'device_id' => 'Cihaz kimliği',
        'locale' => 'Dil',
        'enabled' => 'Etkin',
    ];

    public static function getPages(): array
    {
        return ['index' => ManagePushDevices::route('/')];
    }
}
