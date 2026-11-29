<?php

namespace App\Policies;

use App\Models\Quiz;
use App\Models\User;

class QuizPolicy
{
    public function view(User $user, Quiz $quiz): bool
    {
        return $user->id === $quiz->creator_id || $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isMentor() || $user->isAdmin();
    }

    public function update(User $user, Quiz $quiz): bool
    {
        return ($user->id === $quiz->creator_id && $user->isMentor()) || $user->isAdmin();
    }

    public function delete(User $user, Quiz $quiz): bool
    {
        return ($user->id === $quiz->creator_id && $user->isMentor()) || $user->isAdmin();
    }

    public function moderate(User $user, Quiz $quiz): bool
    {
        return $user->isAdmin();
    }
}
