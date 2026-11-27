<?php

namespace App\Policies;

use App\Models\ShiftCal\NotificationPreference;
use App\Models\User;

class ShiftCalNotificationPreferencePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('ViewAny:NotificationPreference');
    }

    public function view(User $user, NotificationPreference $record): bool
    {
        return $user->can('View:NotificationPreference');
    }
}
