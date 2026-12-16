<?php

namespace App\Policies;

use App\Models\Consent;
use App\Models\User;

class ConsentPolicy
{
    public function view(User $user, Consent $consent): bool
    {
        return $consent->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Consent $consent): bool
    {
        return $consent->user_id === $user->id;
    }

    public function delete(User $user, Consent $consent): bool
    {
        return $consent->user_id === $user->id;
    }
}
