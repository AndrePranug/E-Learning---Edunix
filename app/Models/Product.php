<?php

namespace App\Models;

use App\Enums\ListingStatus;
use App\Enums\ProductType;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'mentor_id',
    'category_id',
    'title',
    'slug',
    'short_description',
    'description',
    'thumbnail_path',
    'product_type',
    'price',
    'discount_price',
    'is_bundle',
    'bundle_contents',
    'status',
    'rejection_reason',
    'is_featured',
    'published_at',
])]
class Product extends Model
{
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'product_type' => ProductType::class,
            'price' => 'integer',
            'discount_price' => 'integer',
            'is_bundle' => 'boolean',
            'bundle_contents' => 'array',
            'status' => ListingStatus::class,
            'is_featured' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function mentor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'mentor_id');
    }

    /**
     * @return BelongsTo<Category, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * @return HasMany<ProductFile, $this>
     */
    public function files(): HasMany
    {
        return $this->hasMany(ProductFile::class)->orderBy('sort_order');
    }

    /**
     * @return HasMany<DownloadEntitlement, $this>
     */
    public function entitlements(): HasMany
    {
        return $this->hasMany(DownloadEntitlement::class);
    }

    public function effectivePrice(): int
    {
        return $this->discount_price ?? $this->price;
    }

    /**
     * @param  Builder<Product>  $query
     */
    public function scopePublished(Builder $query): void
    {
        $query->where('status', ListingStatus::Published)
            ->whereNotNull('published_at');
    }

    /**
     * @param  Builder<Product>  $query
     */
    public function scopeFeatured(Builder $query): void
    {
        $query->where('is_featured', true);
    }

    /**
     * @param  Builder<Product>  $query
     */
    public function scopeSearch(Builder $query, ?string $term): void
    {
        $term = trim((string) $term);

        if ($term === '') {
            return;
        }

        $query->where(function (Builder $sub) use ($term): void {
            $sub->where('title', 'like', "%{$term}%")
                ->orWhere('short_description', 'like', "%{$term}%")
                ->orWhereHas('mentor', fn (Builder $mentorQuery) => $mentorQuery->where('name', 'like', "%{$term}%"))
                ->orWhereHas('category', fn (Builder $catQuery) => $catQuery->where('name', 'like', "%{$term}%"));
        });
    }
}
