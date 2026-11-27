<?php

namespace App\Filament\Resources\ShiftCal\PushOutboxes;

use App\Filament\Resources\ShiftCal\PushOutboxes\Pages\ManagePushOutboxes;
use App\Filament\Resources\ShiftCalMonitorResource;
use App\Models\ShiftCal\PushOutbox;

class PushOutboxResource extends ShiftCalMonitorResource
{
    protected static ?string $model = PushOutbox::class;

    protected static ?string $pluralModelLabel = 'Bildirim Kuyruğu';

    protected static ?string $modelLabel = 'Bildirim Kuyruğu';

    protected static string $monitorUserRelation = 'user';

    protected static string $monitorAppRelation = 'app';

    protected static array $monitorFields = [
        'type' => 'Tür',
        'status' => 'Durum',
        'due_at' => 'Gönderim zamanı',
        'expires_at' => 'Geçerlilik sonu',
        'plan_id' => 'Plan kimliği',
        'connection_id' => 'Bağlantı kimliği',
    ];

    public static function getPages(): array
    {
        return ['index' => ManagePushOutboxes::route('/')];
    }
}
