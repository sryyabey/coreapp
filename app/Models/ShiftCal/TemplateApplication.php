<?php

namespace App\Models\ShiftCal;

use App\Policies\ShiftCalTemplateApplicationPolicy;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Model;

#[UsePolicy(ShiftCalTemplateApplicationPolicy::class)]
class TemplateApplication extends Model
{
    use HasMonitoringRelations;

    protected $table = 'shiftcal_template_applications';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $guarded = ['*'];
}
