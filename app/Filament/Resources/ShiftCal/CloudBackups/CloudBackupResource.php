<?php

namespace App\Filament\Resources\ShiftCal\CloudBackups;

use App\Filament\Resources\ShiftCal\CloudBackups\Pages\ManageCloudBackups;
use App\Filament\Resources\ShiftCalMonitorResource;
use App\Models\ShiftCal\CloudBackup;

class CloudBackupResource extends ShiftCalMonitorResource
{
    protected static ?string $model = CloudBackup::class;

    protected static ?string $pluralModelLabel = 'Bulut Yedekleri';

    protected static ?string $modelLabel = 'Bulut Yedekleri';

    protected static string $monitorUserRelation = 'user';

    protected static string $monitorAppRelation = 'app';

    protected static array $monitorFields = [
        'revision' => 'Revizyon',
    ];

    public static function getPages(): array
    {
        return ['index' => ManageCloudBackups::route('/')];
    }
}
