<?php

namespace App\Policies;

use App\Models\Classroom;
use App\Models\User;

class ClassroomPolicy
{
    /** Every action on a classroom, its members and its assignments is for the teacher who owns it. */
    public function manage(User $user, Classroom $classroom): bool
    {
        return $user->isTeacher() && $classroom->user_id === $user->id;
    }
}
