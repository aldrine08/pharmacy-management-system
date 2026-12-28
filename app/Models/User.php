<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Roles assigned to this user.
     */
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'role_user')
            ->withPivot('assigned_by')
            ->withTimestamps();
    }

    /**
     * Locations assigned to this user.
     */
    public function locations(): BelongsToMany
    {
        return $this->belongsToMany(Location::class, 'location_user')
            ->withPivot('is_primary')
            ->withTimestamps();
    }

    /**
 * Check whether the user has any of the supplied roles.
 */
public function hasAnyRole(string ...$roles): bool
{
    if (empty($roles)) {
        return false;
    }

    return $this->roles()
        ->whereIn('roles.name', $roles)
        ->exists();
}

/**
 * Check whether the user has a specific permission.
 */
public function hasPermission(string $permission): bool
{
    // The System Owner has unrestricted system access.
    if ($this->hasAnyRole('owner')) {
        return true;
    }

    return $this->roles()
        ->whereHas('permissions', function ($query) use ($permission) {
            $query->where('permissions.name', $permission);
        })
        ->exists();
}
}