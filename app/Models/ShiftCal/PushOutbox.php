<?php

namespace App\Models\ShiftCal;

use App\Policies\ShiftCalPushOutboxPolicy;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Model;

#[UsePolicy(ShiftCalPushOutboxPolicy::class)]
class PushOutbox extends Model
{
    use HasMonitoringRelations;

    protected $table = 'shiftcal_push_outbox';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $guarded = ['*'];
}
