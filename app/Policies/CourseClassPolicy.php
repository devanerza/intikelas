<?php

namespace App\Policies;

use App\Models\CourseClass;
use App\Models\User;

class CourseClassPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('classes.manage')
            || $user->can('attendance.view')
            || $user->can('materials.view');
    }

    public function view(User $user, CourseClass $courseClass): bool
    {
        if ($user->can('classes.manage')) {
            return true;
        }

        if ($user->can('attendance.manage') || $user->can('materials.manage')) {
            return $courseClass->lecturer_id === $user->id;
        }

        return $courseClass->students()->whereKey($user->id)->exists();
    }

    public function create(User $user): bool
    {
        return $user->can('classes.manage');
    }

    public function update(User $user, CourseClass $courseClass): bool
    {
        return $user->can('classes.manage');
    }

    public function delete(User $user, CourseClass $courseClass): bool
    {
        return $user->can('classes.manage')
            && ! $courseClass->attendanceSessions()->exists()
            && ! $courseClass->materials()->exists()
            && ! $courseClass->assignments()->exists()
            && ! \App\Models\CalendarEvent::where('course_class_id', $courseClass->id)->exists()
            && ! \Illuminate\Support\Facades\DB::table('class_student')->where('course_class_id', $courseClass->id)->exists();
    }
}
