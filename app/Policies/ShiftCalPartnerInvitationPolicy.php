<?php

namespace App\Policies;

use App\Models\ShiftCal\PartnerInvitation;
use App\Models\User;

class ShiftCalPartnerInvitationPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('ViewAny:PartnerInvitation');
    }

    public function view(User $user, PartnerInvitation $record): bool
    {
        return $user->can('View:PartnerInvitation');
    }
}
