<?php

namespace App\Policies;

use App\Models\SchoolClass;
use App\Models\User;

class SchoolClassPolicy
{
    public function view(User $user, SchoolClass $schoolClass): bool
    {
        return $schoolClass->teacher_id === $user->id || $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isTeacher() || $user->isAdmin();
    }

    public function update(User $user, SchoolClass $schoolClass): bool
    {
        return $schoolClass->teacher_id === $user->id || $user->isAdmin();
    }

    public function delete(User $user, SchoolClass $schoolClass): bool
    {
        return $schoolClass->teacher_id === $user->id || $user->isAdmin();
    }
}
