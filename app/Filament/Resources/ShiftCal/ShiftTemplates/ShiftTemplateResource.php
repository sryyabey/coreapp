<?php

namespace App\Filament\Resources\ShiftCal\ShiftTemplates;

use App\Filament\Resources\ShiftCal\ShiftTemplates\Pages\ManageShiftTemplates;
use App\Filament\Resources\ShiftCalMonitorResource;
use App\Models\ShiftCal\ShiftTemplate;

class ShiftTemplateResource extends ShiftCalMonitorResource
{
    protected static ?string $model = ShiftTemplate::class;

    protected static ?string $pluralModelLabel = 'Vardiya Şablonları';

    protected static ?string $modelLabel = 'Vardiya Şablonları';

    protected static string $monitorUserRelation = 'user';

    protected static string $monitorAppRelation = 'app';

    protected static array $monitorFields = [
        'name' => 'Şablon',
        'type' => 'Tür',
        'start_time' => 'Başlangıç saati',
        'end_time' => 'Bitiş saati',
        'end_day_offset' => 'Gün farkı',
        'color' => 'Renk',
        'note' => 'Not',
    ];

    public static function getPages(): array
    {
        return ['index' => ManageShiftTemplates::route('/')];
    }
}
