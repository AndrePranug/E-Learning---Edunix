<?php

namespace App\Policies;

use App\Models\MentorProfile;
use App\Models\User;

class MentorProfilePolicy
{
    public function view(User $user, MentorProfile $mentorProfile): bool
    {
        return $user->id === $mentorProfile->user_id || $user->isAdmin();
    }

    public function update(User $user, MentorProfile $mentorProfile): bool
    {
        return ($user->id === $mentorProfile->user_id && $user->isMentor()) || $user->isAdmin();
    }

    public function moderate(User $user, MentorProfile $mentorProfile): bool
    {
        return $user->isAdmin();
    }
}
