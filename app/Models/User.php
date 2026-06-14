<?php

namespace App\Models;

use App\Enums\RoleType;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role_id'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function hasRole(RoleType|string $role): bool
    {
        if (! $this->role) {
            return false;
        }

        $slug = $role instanceof RoleType ? $role->value : $role;

        return $this->role->slug === $slug;
    }

    /**
     * @param  list<RoleType|string>  $roles
     */
    public function hasAnyRole(array $roles): bool
    {
        foreach ($roles as $role) {
            if ($this->hasRole($role)) {
                return true;
            }
        }

        return false;
    }

    public function isSuperAdmin(): bool
    {
        return $this->hasRole(RoleType::SuperAdmin);
    }

    public function isPlacementOfficer(): bool
    {
        return $this->hasRole(RoleType::PlacementOfficer);
    }

    public function isFaculty(): bool
    {
        return $this->hasRole(RoleType::Faculty);
    }

    public function isStudent(): bool
    {
        return $this->hasRole(RoleType::Student);
    }

    public function isCompanyHr(): bool
    {
        return $this->hasRole(RoleType::CompanyHr);
    }

    public function roleLabel(): string
    {
        return $this->role?->name ?? 'Unassigned';
    }
}
