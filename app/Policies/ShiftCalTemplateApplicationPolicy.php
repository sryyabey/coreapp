<?php

namespace App\Policies;

use App\Models\ShiftCal\TemplateApplication;
use App\Models\User;

class ShiftCalTemplateApplicationPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('ViewAny:TemplateApplication');
    }

    public function view(User $user, TemplateApplication $record): bool
    {
        return $user->can('View:TemplateApplication');
    }
}
