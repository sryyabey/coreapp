<?php

namespace App\Policies;

use App\Models\ShiftCal\PushDelivery;
use App\Models\User;

class ShiftCalPushDeliveryPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('ViewAny:PushDelivery');
    }

    public function view(User $user, PushDelivery $record): bool
    {
        return $user->can('View:PushDelivery');
    }
}
