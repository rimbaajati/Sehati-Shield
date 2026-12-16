<?php

namespace App\Policies;

use App\Models\ModuleProgress;
use App\Models\User;

class ModuleProgressPolicy
{
    public function view(User $user, ModuleProgress $moduleProgress): bool
    {
        return $moduleProgress->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, ModuleProgress $moduleProgress): bool
    {
        return $moduleProgress->user_id === $user->id;
    }

    public function delete(User $user, ModuleProgress $moduleProgress): bool
    {
        return $moduleProgress->user_id === $user->id;
    }
}
