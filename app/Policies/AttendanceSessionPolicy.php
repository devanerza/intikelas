<?php

namespace App\Policies;

use App\Models\AttendanceSession;
use App\Models\CourseClass;
use App\Models\User;

class AttendanceSessionPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('attendance.view');
    }

    public function view(User $user, AttendanceSession $session): bool
    {
        if ($user->can('classes.manage')) {
            return true;
        }

        if ($user->can('attendance.manage')) {
            return $session->courseClass->lecturer_id === $user->id;
        }

        return $user->can('attendance.view')
            && $session->courseClass->students()->whereKey($user->id)->exists();
    }

    public function create(User $user, CourseClass $courseClass): bool
    {
        return $user->can('attendance.manage')
            && $courseClass->lecturer_id === $user->id;
    }

    public function close(User $user, AttendanceSession $session): bool
    {
        return $user->can('attendance.manage')
            && $session->courseClass->lecturer_id === $user->id
            && $session->isOpen();
    }

    public function checkin(User $user, AttendanceSession $session): bool
    {
        return $user->can('attendance.checkin')
            && $session->courseClass->students()->whereKey($user->id)->exists();
    }
}
