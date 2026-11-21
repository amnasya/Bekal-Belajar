<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Worksheet;

class WorksheetPolicy
{
    /** View, edit, print, delete: only the teacher who made it. */
    public function manage(User $user, Worksheet $worksheet): bool
    {
        return $user->isTeacher() && $worksheet->user_id === $user->id;
    }
}
