<?php

namespace App\Policies;

use App\Models\CourseClass;
use App\Models\Material;
use App\Models\User;

class MaterialPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('materials.view');
    }

    public function view(User $user, Material $material): bool
    {
        return $this->download($user, $material);
    }

    public function create(User $user, CourseClass $courseClass): bool
    {
        return $user->can('materials.manage')
            && $courseClass->lecturer_id === $user->id;
    }

    public function update(User $user, Material $material): bool
    {
        return $user->can('materials.manage')
            && $material->courseClass->lecturer_id === $user->id;
    }

    public function delete(User $user, Material $material): bool
    {
        return $this->update($user, $material);
    }

    public function download(User $user, Material $material): bool
    {
        if ($user->can('classes.manage')) {
            return true;
        }

        if ($user->can('materials.manage')) {
            return $material->courseClass->lecturer_id === $user->id;
        }

        return $user->can('materials.view')
            && $material->courseClass->students()->whereKey($user->id)->exists();
    }
}
