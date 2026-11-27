<?php

namespace App\Policies;

use App\Models\ShiftCal\SharedPlan;
use App\Models\User;

class ShiftCalSharedPlanPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('ViewAny:SharedPlan');
    }

    public function view(User $user, SharedPlan $record): bool
    {
        return $user->can('View:SharedPlan');
    }
}
