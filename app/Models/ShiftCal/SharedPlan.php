<?php

namespace App\Models\ShiftCal;

use App\Policies\ShiftCalSharedPlanPolicy;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Model;

#[UsePolicy(ShiftCalSharedPlanPolicy::class)]
class SharedPlan extends Model
{
    use HasMonitoringRelations;

    protected $table = 'shiftcal_shared_plans';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $guarded = ['*'];
}
