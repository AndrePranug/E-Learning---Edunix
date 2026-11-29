<?php

namespace App\Policies;

use App\Models\PayoutRequest;
use App\Models\User;

class PayoutRequestPolicy
{
    public function view(User $user, PayoutRequest $payout): bool
    {
        return $user->id === $payout->mentor_id || $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isMentor();
    }

    public function manage(User $user, PayoutRequest $payout): bool
    {
        return $user->isAdmin();
    }
}
