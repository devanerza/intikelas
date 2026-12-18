<?php

namespace App\Policies;

use App\Models\Assignment;
use App\Models\CourseClass;
use App\Models\User;

class AssignmentPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('assignments.manage') || $user->can('submissions.create');
    }

    public function view(User $user, Assignment $assignment): bool
    {
        if ($user->can('assignments.manage')) {
            return $assignment->courseClass->lecturer_id === $user->id;
        }

        return $user->can('submissions.create')
            && $assignment->courseClass->students()->whereKey($user->id)->exists();
    }

    public function create(User $user, CourseClass $courseClass): bool
    {
        return $user->can('assignments.manage')
            && $courseClass->lecturer_id === $user->id;
    }

    public function update(User $user, Assignment $assignment): bool
    {
        return $user->can('assignments.manage')
            && $assignment->courseClass->lecturer_id === $user->id;
    }

    public function delete(User $user, Assignment $assignment): bool
    {
        return $this->update($user, $assignment);
    }
}
