<?php

namespace App\Filament\Resources\ShiftCal\SharedPlans;

use App\Filament\Resources\ShiftCal\SharedPlans\Pages\ManageSharedPlans;
use App\Filament\Resources\ShiftCalMonitorResource;
use App\Models\ShiftCal\SharedPlan;

class SharedPlanResource extends ShiftCalMonitorResource
{
    protected static ?string $model = SharedPlan::class;

    protected static ?string $pluralModelLabel = 'Ortak Planlar';

    protected static ?string $modelLabel = 'Ortak Planlar';

    protected static string $monitorUserRelation = 'proposer';

    protected static string $monitorAppRelation = 'app';

    protected static array $monitorFields = [
        'recipient.email' => 'Alıcı e-postası',
        'title' => 'Başlık',
        'starts_at' => 'Başlangıç',
        'ends_at' => 'Bitiş',
        'timezone' => 'Saat dilimi',
        'status' => 'Durum',
        'connection_id' => 'Bağlantı kimliği',
    ];

    public static function getPages(): array
    {
        return ['index' => ManageSharedPlans::route('/')];
    }
}
