<?php

namespace App\Filament\Resources\ShiftCal\WageSettings;

use App\Filament\Resources\ShiftCal\WageSettings\Pages\ManageWageSettings;
use App\Filament\Resources\ShiftCalMonitorResource;
use App\Models\ShiftCal\WageSetting;

class WageSettingResource extends ShiftCalMonitorResource
{
    protected static ?string $model = WageSetting::class;

    protected static ?string $pluralModelLabel = 'Ücret Ayarları';

    protected static ?string $modelLabel = 'Ücret Ayarları';

    protected static string $monitorUserRelation = 'user';

    protected static string $monitorAppRelation = 'app';

    protected static array $monitorFields = [
        'hourly_rate' => 'Saatlik ücret',
        'overtime_multiplier' => 'Mesai çarpanı',
        'currency' => 'Para birimi',
        'weekly_target_minutes' => 'Haftalık hedef (dakika)',
    ];

    public static function getPages(): array
    {
        return ['index' => ManageWageSettings::route('/')];
    }
}
