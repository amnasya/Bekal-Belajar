<?php

namespace App\Policies;

use App\Models\Child;
use App\Models\User;

class ChildPolicy
{
    /** Every action on a child (view, edit, delete, activate) is for its own parent only. */
    public function manage(User $user, Child $child): bool
    {
        return $user->isParent() && $child->user_id === $user->id;
    }
}
