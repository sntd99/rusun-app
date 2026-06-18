<?php

namespace App\Models\Concerns;

use App\Models\Role;

trait HasRoles
{
    public function roles()
    {
        return $this->belongsToMany(Role::class)->withTimestamps();
    }

    public function hasRole(string $slug): bool
    {
        return $this->roles->contains(fn ($role) => $role->slug === $slug);
    }

    public function hasAnyRole(array $slugs): bool
    {
        return $this->roles->contains(fn ($role) => in_array($role->slug, $slugs, true));
    }

    public function permissions()
    {
        // permissions lewat roles (many-to-many through)
        return $this->roles->flatMap->permissions->unique('id');
    }

    public function hasPermission(string $permissionSlug): bool
    {
        return $this->permissions()->contains(fn ($p) => $p->slug === $permissionSlug);
    }
}
