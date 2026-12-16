<?php

namespace App\Policies;

use App\Models\GameProgress;
use App\Models\User;

class GameProgressPolicy
{
    public function view(User $user, GameProgress $gameProgress): bool
    {
        return $gameProgress->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, GameProgress $gameProgress): bool
    {
        return $gameProgress->user_id === $user->id;
    }

    public function delete(User $user, GameProgress $gameProgress): bool
    {
        return $gameProgress->user_id === $user->id;
    }
}
