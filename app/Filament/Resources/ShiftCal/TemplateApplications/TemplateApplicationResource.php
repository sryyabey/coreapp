<?php

namespace App\Filament\Resources\ShiftCal\TemplateApplications;

use App\Filament\Resources\ShiftCal\TemplateApplications\Pages\ManageTemplateApplications;
use App\Filament\Resources\ShiftCalMonitorResource;
use App\Models\ShiftCal\TemplateApplication;

class TemplateApplicationResource extends ShiftCalMonitorResource
{
    protected static ?string $model = TemplateApplication::class;

    protected static ?string $pluralModelLabel = 'Şablon Uygulamaları';

    protected static ?string $modelLabel = 'Şablon Uygulamaları';

    protected static string $monitorUserRelation = 'user';

    protected static string $monitorAppRelation = 'app';

    protected static array $monitorFields = [
        'state' => 'Durum',
    ];

    public static function getPages(): array
    {
        return ['index' => ManageTemplateApplications::route('/')];
    }
}
