<?php

namespace App\Models;

use App\Enums\RoleName;
use App\Enums\UserStatus;
use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'status', 'email_verified_at'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'status' => UserStatus::class,
        ];
    }

    /**
     * @return BelongsToMany<Role, $this>
     */
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class)->withTimestamps();
    }

    /**
     * @return HasOne<UserProfile, $this>
     */
    public function userProfile(): HasOne
    {
        return $this->hasOne(UserProfile::class);
    }

    /**
     * @return HasOne<MentorProfile, $this>
     */
    public function mentorProfile(): HasOne
    {
        return $this->hasOne(MentorProfile::class);
    }

    /**
     * @return HasMany<SocialAccount, $this>
     */
    public function socialAccounts(): HasMany
    {
        return $this->hasMany(SocialAccount::class);
    }

    /**
     * @return HasMany<Course, $this>
     */
    public function courses(): HasMany
    {
        return $this->hasMany(Course::class, 'mentor_id');
    }

    /**
     * @return HasMany<Product, $this>
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'mentor_id');
    }

    /**
     * @return HasMany<Enrollment, $this>
     */
    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    /**
     * @return HasMany<DownloadEntitlement, $this>
     */
    public function downloadEntitlements(): HasMany
    {
        return $this->hasMany(DownloadEntitlement::class);
    }

    public function hasRole(string|RoleName $role): bool
    {
        $roleName = $role instanceof RoleName ? $role->value : $role;

        if ($this->relationLoaded('roles')) {
            return $this->roles->contains('name', $roleName);
        }

        return $this->roles()->where('name', $roleName)->exists();
    }

    /**
     * @param  array<int, string|RoleName>  $roles
     */
    public function hasAnyRole(array $roles): bool
    {
        $roleNames = array_map(
            static fn (string|RoleName $role): string => $role instanceof RoleName ? $role->value : $role,
            $roles,
        );

        if ($this->relationLoaded('roles')) {
            return $this->roles->whereIn('name', $roleNames)->isNotEmpty();
        }

        return $this->roles()->whereIn('name', $roleNames)->exists();
    }

    public function hasPermission(string $permission): bool
    {
        if ($this->hasRole(RoleName::Admin)) {
            return true;
        }

        return $this->roles()
            ->whereHas('permissions', fn ($query) => $query->where('name', $permission))
            ->exists();
    }

    public function assignRole(string|RoleName $role): void
    {
        $roleEnum = $role instanceof RoleName ? $role : RoleName::tryFrom($role);
        $roleName = $roleEnum?->value ?? (string) $role;

        $roleModel = Role::query()->firstOrCreate(
            ['name' => $roleName],
            ['label' => $roleEnum?->label() ?? ucfirst($roleName)],
        );

        $this->roles()->syncWithoutDetaching([$roleModel->id]);
    }

    public function removeRole(string|RoleName $role): void
    {
        $roleName = $role instanceof RoleName ? $role->value : $role;
        $roleModel = Role::query()->where('name', $roleName)->first();

        if ($roleModel !== null) {
            $this->roles()->detach($roleModel->id);
        }
    }

    public function isActive(): bool
    {
        return ($this->status ?? UserStatus::Active) === UserStatus::Active;
    }

    public function isSuspended(): bool
    {
        return $this->status === UserStatus::Suspended;
    }

    public function isAdmin(): bool
    {
        return $this->hasRole(RoleName::Admin);
    }

    public function isMentor(): bool
    {
        return $this->hasRole(RoleName::Mentor);
    }

    public function isBuyer(): bool
    {
        return $this->hasRole(RoleName::Buyer);
    }
}
