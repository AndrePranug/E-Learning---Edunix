<?php

namespace App\Policies;

use App\Models\User;
use App\Models\UserProfile;

class UserProfilePolicy
{
    public function view(User $user, UserProfile $userProfile): bool
    {
        return $user->id === $userProfile->user_id || $user->isAdmin();
    }

    public function update(User $user, UserProfile $userProfile): bool
    {
        return $user->id === $userProfile->user_id || $user->isAdmin();
    }
}
