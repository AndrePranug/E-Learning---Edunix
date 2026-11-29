<?php

namespace App\Services;

use App\Enums\EnrollmentStatus;
use App\Enums\ListingStatus;
use App\Models\DownloadEntitlement;
use App\Models\Product;
use App\Models\ProductFile;
use App\Models\User;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Collection;

class ProductDownloadService
{
    public function grantEntitlement(
        User $user,
        Product $product,
        ?int $orderId = null,
        ?int $downloadLimit = null,
        ?DateTimeInterface $expiresAt = null,
    ): DownloadEntitlement {
        return DownloadEntitlement::query()->updateOrCreate(
            [
                'user_id' => $user->id,
                'product_id' => $product->id,
            ],
            [
                'order_id' => $orderId,
                'status' => EnrollmentStatus::Active,
                'download_limit' => $downloadLimit,
                'granted_at' => now(),
                'expires_at' => $expiresAt,
            ],
        );
    }

    public function activeEntitlement(User $user, Product $product): ?DownloadEntitlement
    {
        $entitlement = DownloadEntitlement::query()
            ->active()
            ->where('user_id', $user->id)
            ->where('product_id', $product->id)
            ->first();

        if ($entitlement !== null && ! $entitlement->canDownload()) {
            return null;
        }

        return $entitlement;
    }

    public function canDownloadFile(?User $user, Product $product, ProductFile $file): bool
    {
        if ($file->product_id !== $product->id) {
            return false;
        }

        if ($file->is_preview) {
            return $product->status === ListingStatus::Published
                || ($user !== null && ($user->id === $product->mentor_id || $user->isAdmin()));
        }

        if ($user === null) {
            return false;
        }

        if ($user->id === $product->mentor_id || $user->isAdmin()) {
            return true;
        }

        return $this->activeEntitlement($user, $product) !== null;
    }

    public function recordDownload(User $user, Product $product, ProductFile $file): void
    {
        if ($file->is_preview || $user->id === $product->mentor_id || $user->isAdmin()) {
            return;
        }

        $entitlement = $this->activeEntitlement($user, $product);

        if ($entitlement !== null) {
            $entitlement->increment('download_count');
            $entitlement->update(['last_downloaded_at' => now()]);
        }
    }

    /**
     * @return Collection<int, DownloadEntitlement>
     */
    public function buyerEntitlements(User $user): Collection
    {
        return DownloadEntitlement::query()
            ->active()
            ->where('user_id', $user->id)
            ->with(['product.category', 'product.files'])
            ->orderByDesc('granted_at')
            ->get();
    }
}
