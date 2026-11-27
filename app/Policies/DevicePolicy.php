<?php

namespace App\Policies;

use App\Models\Device;
use App\Models\User;

class DevicePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('ViewAny:Device');
    }

    public function view(User $user, Device $record): bool
    {
        return $user->can('View:Device');
    }
}
