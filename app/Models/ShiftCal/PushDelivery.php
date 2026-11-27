<?php

namespace App\Models\ShiftCal;

use App\Policies\ShiftCalPushDeliveryPolicy;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Model;

#[UsePolicy(ShiftCalPushDeliveryPolicy::class)]
class PushDelivery extends Model
{
    use HasMonitoringRelations;

    protected $table = 'shiftcal_push_deliveries';

    protected $guarded = ['*'];
}
