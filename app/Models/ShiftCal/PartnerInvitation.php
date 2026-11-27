<?php

namespace App\Models\ShiftCal;

use App\Policies\ShiftCalPartnerInvitationPolicy;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Model;

#[UsePolicy(ShiftCalPartnerInvitationPolicy::class)]
class PartnerInvitation extends Model
{
    use HasMonitoringRelations;

    protected $table = 'shiftcal_partner_invitations';

    protected $guarded = ['*'];
}
