<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Question;

class QuestionPolicy
{
    /**
     * Soru oluşturmaya izin ver
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Soruyu güncelleye izin ver
     */
    public function update(User $user, Question $question): bool
    {
        return $user->id === $question->user_id;
    }

    /**
     * Soruyu silmeye izin ver
     */
    public function delete(User $user, Question $question): bool
    {
        return $user->id === $question->user_id;
    }
}
