<?php

namespace App\Policies;

use App\Models\CalendarEvent;
use App\Models\CourseClass;
use App\Models\User;

class CalendarEventPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, CalendarEvent $event): bool
    {
        if ($user->can('events.manage') && $user->hasRole('admin')) {
            return true;
        }

        if ($event->course_class_id === null) {
            return true;
        }

        return $event->courseClass->students()->whereKey($user->id)->exists()
            || $event->courseClass->lecturer_id === $user->id;
    }

    public function create(User $user, ?CourseClass $class = null): bool
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        return $user->hasRole('dosen')
            && $class !== null
            && $class->lecturer_id === $user->id;
    }

    public function update(User $user, CalendarEvent $event): bool
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        return $user->hasRole('dosen')
            && $event->created_by === $user->id
            && $event->type === 'perkuliahan';
    }

    public function delete(User $user, CalendarEvent $event): bool
    {
        return $this->update($user, $event);
    }
}
