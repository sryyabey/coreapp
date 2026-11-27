<?php

namespace App\Models\ShiftCal;

use App\Policies\ShiftCalNotificationPreferencePolicy;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Model;

#[UsePolicy(ShiftCalNotificationPreferencePolicy::class)]
class NotificationPreference extends Model
{
    use HasMonitoringRelations;

    protected $table = 'shiftcal_notification_preferences';

    protected $guarded = ['*'];
}
