<?php

namespace App\Filament\Resources\ShiftCal\Events;

use App\Filament\Resources\ShiftCal\Events\Pages\ManageEvents;
use App\Filament\Resources\ShiftCalMonitorResource;
use App\Models\ShiftCal\Event;

class EventResource extends ShiftCalMonitorResource
{
    protected static ?string $model = Event::class;

    protected static ?string $pluralModelLabel = 'Vardiyalar ve Etkinlikler';

    protected static ?string $modelLabel = 'Vardiyalar ve Etkinlikler';

    protected static string $monitorUserRelation = 'user';

    protected static string $monitorAppRelation = 'app';

    protected static array $monitorFields = [
        'type' => 'Tür',
        'starts_at' => 'Başlangıç',
        'ends_at' => 'Bitiş',
        'timezone' => 'Saat dilimi',
        'color' => 'Renk',
        'note' => 'Not',
    ];

    public static function getPages(): array
    {
        return ['index' => ManageEvents::route('/')];
    }
}
