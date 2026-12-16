<?php

namespace App\Policies;

use App\Models\AssessmentAnswer;
use App\Models\User;

class AssessmentAnswerPolicy
{
    public function view(User $user, AssessmentAnswer $assessmentAnswer): bool
    {
        return $assessmentAnswer->assessment?->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, AssessmentAnswer $assessmentAnswer): bool
    {
        return $assessmentAnswer->assessment?->user_id === $user->id;
    }

    public function delete(User $user, AssessmentAnswer $assessmentAnswer): bool
    {
        return $assessmentAnswer->assessment?->user_id === $user->id;
    }
}
