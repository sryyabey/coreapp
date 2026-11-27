<?php

namespace App\Policies;

use App\Models\ShiftCal\CloudBackup;
use App\Models\User;

class ShiftCalCloudBackupPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('ViewAny:CloudBackup');
    }

    public function view(User $user, CloudBackup $record): bool
    {
        return $user->can('View:CloudBackup');
    }
}
