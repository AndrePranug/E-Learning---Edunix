<?php

namespace App\Models;

use App\Enums\CourseLevel;
use App\Enums\ListingStatus;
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
    'level',
    'language',
    'duration_minutes',
    'learning_outcomes',
    'requirements',
    'target_audience',
    'price',
    'discount_price',
    'sale_starts_at',
    'sale_ends_at',
    'status',
    'rejection_reason',
    'is_featured',
    'published_at',
])]
class Course extends Model
{
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'level' => CourseLevel::class,
            'duration_minutes' => 'integer',
            'learning_outcomes' => 'array',
            'requirements' => 'array',
            'target_audience' => 'array',
            'price' => 'integer',
            'discount_price' => 'integer',
            'sale_starts_at' => 'datetime',
            'sale_ends_at' => 'datetime',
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
     * @return HasMany<CourseSection, $this>
     */
    public function sections(): HasMany
    {
        return $this->hasMany(CourseSection::class)->orderBy('sort_order');
    }

    /**
     * @return HasMany<Lesson, $this>
     */
    public function lessons(): HasMany
    {
        return $this->hasMany(Lesson::class)->orderBy('sort_order');
    }

    /**
     * @return HasMany<Enrollment, $this>
     */
    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    public function effectivePrice(): int
    {
        if ($this->discount_price === null) {
            return $this->price;
        }

        $now = now();
        $afterStart = $this->sale_starts_at === null || $now->greaterThanOrEqualTo($this->sale_starts_at);
        $beforeEnd = $this->sale_ends_at === null || $now->lessThanOrEqualTo($this->sale_ends_at);

        return ($afterStart && $beforeEnd) ? $this->discount_price : $this->price;
    }

    /**
     * @param  Builder<Course>  $query
     */
    public function scopePublished(Builder $query): void
    {
        $query->where('status', ListingStatus::Published)
            ->whereNotNull('published_at');
    }

    /**
     * @param  Builder<Course>  $query
     */
    public function scopeFeatured(Builder $query): void
    {
        $query->where('is_featured', true);
    }

    /**
     * @param  Builder<Course>  $query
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
