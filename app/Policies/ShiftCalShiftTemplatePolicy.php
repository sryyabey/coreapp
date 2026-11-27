<?php

namespace App\Policies;

use App\Models\ShiftCal\ShiftTemplate;
use App\Models\User;

class ShiftCalShiftTemplatePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('ViewAny:ShiftTemplate');
    }

    public function view(User $user, ShiftTemplate $record): bool
    {
        return $user->can('View:ShiftTemplate');
    }
}
