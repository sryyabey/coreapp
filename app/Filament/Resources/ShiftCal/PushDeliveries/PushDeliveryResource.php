<?php

namespace App\Filament\Resources\ShiftCal\PushDeliveries;

use App\Filament\Resources\ShiftCal\PushDeliveries\Pages\ManagePushDeliveries;
use App\Filament\Resources\ShiftCalMonitorResource;
use App\Models\ShiftCal\PushDelivery;

class PushDeliveryResource extends ShiftCalMonitorResource
{
    protected static ?string $model = PushDelivery::class;

    protected static ?string $pluralModelLabel = 'Bildirim Teslimatları';

    protected static ?string $modelLabel = 'Bildirim Teslimatları';

    protected static string $monitorUserRelation = 'outbox.user';

    protected static string $monitorAppRelation = 'outbox.app';

    protected static array $monitorFields = [
        'outbox_id' => 'Kuyruk kimliği',
        'push_device_id' => 'Bildirim cihazı',
        'status' => 'Durum',
        'attempts' => 'Deneme',
        'last_error' => 'Son hata',
        'provider_id' => 'Sağlayıcı kimliği',
    ];

    public static function getPages(): array
    {
        return ['index' => ManagePushDeliveries::route('/')];
    }
}
