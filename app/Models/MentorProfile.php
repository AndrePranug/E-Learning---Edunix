<?php

namespace App\Models;

use App\Enums\MentorStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'user_id',
    'slug',
    'display_name',
    'headline',
    'expertise',
    'bio',
    'avatar_path',
    'social_links',
    'status',
    'rejection_reason',
    'approved_at',
])]
class MentorProfile extends Model
{
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'social_links' => 'array',
            'status' => MentorStatus::class,
            'approved_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isApproved(): bool
    {
        return $this->status === MentorStatus::Approved;
    }

    /**
     * @return HasMany<Course, $this>
     */
    public function courses(): HasMany
    {
        return $this->hasMany(Course::class, 'mentor_id', 'user_id');
    }

    /**
     * @return HasMany<Product, $this>
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'mentor_id', 'user_id');
    }

    /**
     * @param  Builder<MentorProfile>  $query
     */
    public function scopeApproved(Builder $query): void
    {
        $query->where('status', MentorStatus::Approved);
    }
}
