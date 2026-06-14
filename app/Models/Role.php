<?php

namespace App\Models;

use App\Enums\RoleType;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'slug', 'description'])]
class Role extends Model
{
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function isRole(RoleType|string $role): bool
    {
        $slug = $role instanceof RoleType ? $role->value : $role;

        return $this->slug === $slug;
    }

    public static function findBySlug(RoleType|string $role): ?self
    {
        $slug = $role instanceof RoleType ? $role->value : $role;

        return static::query()->where('slug', $slug)->first();
    }
}
