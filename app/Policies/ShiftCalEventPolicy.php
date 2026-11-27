<?php

namespace App\Policies;

use App\Models\ShiftCal\Event;
use App\Models\User;

class ShiftCalEventPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('ViewAny:Event');
    }

    public function view(User $user, Event $record): bool
    {
        return $user->can('View:Event');
    }
}
