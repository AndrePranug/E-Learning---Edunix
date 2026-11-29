<?php

namespace App\Policies;

use App\Enums\ListingStatus;
use App\Models\Course;
use App\Models\User;

class CoursePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isMentor() || $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isMentor() || $user->isAdmin();
    }

    public function view(User $user, Course $course): bool
    {
        return $user->id === $course->mentor_id || $user->isAdmin();
    }

    public function update(User $user, Course $course): bool
    {
        return ($user->id === $course->mentor_id && $user->isMentor()) || $user->isAdmin();
    }

    public function delete(User $user, Course $course): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $user->id === $course->mentor_id
            && $user->isMentor()
            && in_array($course->status, [ListingStatus::Draft, ListingStatus::Rejected], true);
    }

    public function submitForReview(User $user, Course $course): bool
    {
        return $user->id === $course->mentor_id
            && $user->isMentor()
            && in_array($course->status, [ListingStatus::Draft, ListingStatus::Rejected], true);
    }

    public function moderate(User $user, Course $course): bool
    {
        return $user->isAdmin();
    }
}
