<?php

namespace App\Policies;

use App\Models\ShiftCal\WageSetting;
use App\Models\User;

class ShiftCalWageSettingPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('ViewAny:WageSetting');
    }

    public function view(User $user, WageSetting $record): bool
    {
        return $user->can('View:WageSetting');
    }
}
