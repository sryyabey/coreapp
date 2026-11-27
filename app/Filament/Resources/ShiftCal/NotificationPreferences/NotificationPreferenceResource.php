<?php

namespace App\Filament\Resources\ShiftCal\NotificationPreferences;

use App\Filament\Resources\ShiftCal\NotificationPreferences\Pages\ManageNotificationPreferences;
use App\Filament\Resources\ShiftCalMonitorResource;
use App\Models\ShiftCal\NotificationPreference;

class NotificationPreferenceResource extends ShiftCalMonitorResource
{
    protected static ?string $model = NotificationPreference::class;

    protected static ?string $pluralModelLabel = 'Bildirim Tercihleri';

    protected static ?string $modelLabel = 'Bildirim Tercihleri';

    protected static string $monitorUserRelation = 'user';

    protected static string $monitorAppRelation = 'app';

    protected static array $monitorFields = [
        'shared_updates' => 'Paylaşım güncellemeleri',
        'shared_cancellations' => 'Paylaşım iptalleri',
        'show_details' => 'Detay göster',
        'work_enabled' => 'İş hatırlatması',
        'work_minutes' => 'İş (dakika)',
        'duty_enabled' => 'Nöbet hatırlatması',
        'duty_minutes' => 'Nöbet (dakika)',
        'plan_enabled' => 'Plan hatırlatması',
        'plan_minutes' => 'Plan (dakika)',
    ];

    public static function getPages(): array
    {
        return ['index' => ManageNotificationPreferences::route('/')];
    }
}
