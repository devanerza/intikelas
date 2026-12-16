<?php

namespace App\Policies;

use App\Models\Assignment;
use App\Models\Submission;
use App\Models\User;

class SubmissionPolicy
{
    public function create(User $user, Assignment $assignment): bool
    {
        return $user->can('submissions.create');
    }

    public function viewOwn(User $user, Submission $submission): bool
    {
        return $user->can('submissions.create') && $submission->student_id === $user->id;
    }

    public function download(User $user, Submission $submission): bool
    {
        return $this->viewOwn($user, $submission) || $user->can('grades.manage');
    }

    public function viewAll(User $user, Assignment $assignment): bool
    {
        return $user->can('grades.manage');
    }

    public function grade(User $user, Submission $submission): bool
    {
        return $user->can('grades.manage');
    }

    public function publish(User $user, Assignment $assignment): bool
    {
        return $user->can('grades.manage');
    }
}
