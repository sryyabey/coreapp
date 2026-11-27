<?php

namespace App\Policies;

use App\Models\ShiftCal\PushDevice;
use App\Models\User;

class ShiftCalPushDevicePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('ViewAny:PushDevice');
    }

    public function view(User $user, PushDevice $record): bool
    {
        return $user->can('View:PushDevice');
    }
}
