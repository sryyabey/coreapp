<?php

namespace App\Policies;

use App\Models\ShiftCal\PartnerLink;
use App\Models\User;

class ShiftCalPartnerLinkPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('ViewAny:PartnerLink');
    }

    public function view(User $user, PartnerLink $record): bool
    {
        return $user->can('View:PartnerLink');
    }
}
