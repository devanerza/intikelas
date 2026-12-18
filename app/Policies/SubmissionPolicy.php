<?php

namespace App\Policies;

use App\Models\Assignment;
use App\Models\Submission;
use App\Models\User;

class SubmissionPolicy
{
    public function create(User $user, Assignment $assignment): bool
    {
        return $user->can('submissions.create')
            && $assignment->courseClass->students()->whereKey($user->id)->exists();
    }

    public function viewOwn(User $user, Submission $submission): bool
    {
        return $user->can('submissions.create') && $submission->student_id === $user->id;
    }

    public function download(User $user, Submission $submission): bool
    {
        return $this->viewOwn($user, $submission)
            || ($user->can('grades.manage')
                && $submission->assignment->courseClass->lecturer_id === $user->id);
    }

    public function viewAll(User $user, Assignment $assignment): bool
    {
        return $user->can('grades.manage')
            && $assignment->courseClass->lecturer_id === $user->id;
    }

    public function grade(User $user, Submission $submission): bool
    {
        return $user->can('grades.manage')
            && $submission->assignment->courseClass->lecturer_id === $user->id
            && $submission->assignment->isPastDue();
    }

    public function publish(User $user, Assignment $assignment): bool
    {
        return $user->can('grades.manage')
            && $assignment->courseClass->lecturer_id === $user->id
            && $assignment->isPastDue();
    }
}
