<?php

namespace App\Models;

use App\Enums\ListingStatus;
use App\Enums\QuizDifficulty;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'creator_id',
    'category_id',
    'course_id',
    'course_section_id',
    'lesson_id',
    'title',
    'slug',
    'description',
    'instructions',
    'difficulty',
    'duration_minutes',
    'max_attempts',
    'passing_score',
    'randomize_questions',
    'show_result',
    'show_explanation',
    'is_required_for_completion',
    'is_public',
    'status',
    'rejection_reason',
    'published_at',
])]
class Quiz extends Model
{
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'difficulty' => QuizDifficulty::class,
            'duration_minutes' => 'integer',
            'max_attempts' => 'integer',
            'passing_score' => 'integer',
            'randomize_questions' => 'boolean',
            'show_result' => 'boolean',
            'show_explanation' => 'boolean',
            'is_required_for_completion' => 'boolean',
            'is_public' => 'boolean',
            'status' => ListingStatus::class,
            'published_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    /**
     * @return BelongsTo<Category, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * @return BelongsTo<Course, $this>
     */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * @return HasMany<QuizQuestion, $this>
     */
    public function questions(): HasMany
    {
        return $this->hasMany(QuizQuestion::class)->orderBy('sort_order');
    }

    /**
     * @return HasMany<QuizAttempt, $this>
     */
    public function attempts(): HasMany
    {
        return $this->hasMany(QuizAttempt::class);
    }

    /**
     * @param  Builder<Quiz>  $query
     */
    public function scopePublishedPublic(Builder $query): void
    {
        $query->where('is_public', true)
            ->where('status', ListingStatus::Published)
            ->whereNotNull('published_at');
    }
}
