<?php

namespace App\Models\ShiftCal;

use App\Policies\ShiftCalPushDevicePolicy;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Model;

#[UsePolicy(ShiftCalPushDevicePolicy::class)]
class PushDevice extends Model
{
    use HasMonitoringRelations;

    protected $table = 'shiftcal_push_devices';

    protected $guarded = ['*'];
}
