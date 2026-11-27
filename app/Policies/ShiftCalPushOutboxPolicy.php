<?php

namespace App\Policies;

use App\Models\ShiftCal\PushOutbox;
use App\Models\User;

class ShiftCalPushOutboxPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('ViewAny:PushOutbox');
    }

    public function view(User $user, PushOutbox $record): bool
    {
        return $user->can('View:PushOutbox');
    }
}
