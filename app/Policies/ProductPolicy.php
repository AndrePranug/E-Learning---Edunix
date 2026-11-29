<?php

namespace App\Policies;

use App\Enums\ListingStatus;
use App\Models\Product;
use App\Models\User;

class ProductPolicy
{
    public function view(User $user, Product $product): bool
    {
        return $user->id === $product->mentor_id || $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isMentor() || $user->isAdmin();
    }

    public function update(User $user, Product $product): bool
    {
        return ($user->id === $product->mentor_id && $user->isMentor()) || $user->isAdmin();
    }

    public function delete(User $user, Product $product): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $user->id === $product->mentor_id
            && $user->isMentor()
            && in_array($product->status, [ListingStatus::Draft, ListingStatus::Rejected], true);
    }

    public function submitForReview(User $user, Product $product): bool
    {
        return $user->id === $product->mentor_id
            && $user->isMentor()
            && in_array($product->status, [ListingStatus::Draft, ListingStatus::Rejected], true);
    }

    public function moderate(User $user, Product $product): bool
    {
        return $user->isAdmin();
    }
}
