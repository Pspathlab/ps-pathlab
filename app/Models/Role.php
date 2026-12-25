<?php

namespace App\Models;

use Spatie\Permission\Models\Role as SpatieRole;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Spatie\Permission\PermissionRegistrar;


class Role extends SpatieRole
{
    protected static function booted()
    {
        static::saved(function (Role $role) {
            // Clear global permission cache
            app(PermissionRegistrar::class)->forgetCachedPermissions();

            // Clear per-user caches (load users then clear)
            $role->users()->get()->each(function ($user) {
                if (method_exists($user, 'forgetCachedPermissions')) {
                    $user->forgetCachedPermissions();
                }
            });
        });

        static::deleted(function (Role $role) {
            app(PermissionRegistrar::class)->forgetCachedPermissions();
            $role->users()->get()->each(function ($user) {
                if (method_exists($user, 'forgetCachedPermissions')) {
                    $user->forgetCachedPermissions();
                }
            });
        });

 
       // This triggers when permissions are attached/detached to this role
        static::updated(function () {
            app(PermissionRegistrar::class)->forgetCachedPermissions();
        });
    }

    // IMPORTANT: match Spatie's return type (MorphToMany)
    public function users(): MorphToMany
    {
        return $this->morphedByMany(
            config('auth.providers.users.model'),
            'model',
            config('permission.table_names.model_has_roles'),
            'role_id',
            config('permission.column_names.model_morph_key')
        );
    }
}
