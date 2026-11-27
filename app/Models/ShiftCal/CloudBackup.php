<?php

namespace App\Models\ShiftCal;

use App\Policies\ShiftCalCloudBackupPolicy;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[UsePolicy(ShiftCalCloudBackupPolicy::class)]
class CloudBackup extends Model
{
    use HasFactory;
    use HasMonitoringRelations;

    protected $table = 'shiftcal_cloud_backups';

    protected $guarded = ['id', 'app_id', 'user_id'];

    protected function casts(): array
    {
        return ['payload' => 'encrypted:array', 'revision' => 'integer'];
    }
}
