<?php

namespace App\Models\ShiftCal;

use App\Policies\ShiftCalPartnerLinkPolicy;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Model;

#[UsePolicy(ShiftCalPartnerLinkPolicy::class)]
class PartnerLink extends Model
{
    use HasMonitoringRelations;

    protected $table = 'shiftcal_partner_links';

    protected $guarded = ['*'];
}
