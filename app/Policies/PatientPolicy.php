<?php

namespace App\Policies;

use App\Models\Patient;
use App\Models\User;
use Illuminate\Auth\Access\Response;
use Illuminate\Auth\Access\HandlesAuthorization;

class PatientPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('view_any_Patient');
    }

    public function view(User $user, Patient $Patient): bool
    {
        return $user->hasPermissionTo('view_Patient');
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('create_Patient');
    }

    public function update(User $user, Patient $Patient): bool
    {
        return $user->hasPermissionTo('edit_Patient');
    }

    public function delete(User $user, Patient $Patient): bool
    {
        return $user->hasPermissionTo('delete_Patient');
    }
    
     public function deleteAny(User $user): bool
    {
        return $user->can('delete_any_Patient');
    }
}
