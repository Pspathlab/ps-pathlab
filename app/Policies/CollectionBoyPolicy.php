<?php

namespace App\Policies;

use App\Models\User;
use App\Models\CollectionBoy;
use Illuminate\Auth\Access\HandlesAuthorization;

class CollectionBoyPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->can('view_any_collection::boy');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, CollectionBoy $collectionBoy): bool
    {
        return $user->can('view_collection::boy');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->can('create_collection::boy');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, CollectionBoy $collectionBoy): bool
    {
        return $user->can('update_collection::boy');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, CollectionBoy $collectionBoy): bool
    {
        return $user->can('delete_collection::boy');
    }

    /**
     * Determine whether the user can bulk delete.
     */
    public function deleteAny(User $user): bool
    {
        return $user->can('delete_any_collection::boy');
    }

    /**
     * Determine whether the user can permanently delete.
     */
    public function forceDelete(User $user, CollectionBoy $collectionBoy): bool
    {
        return $user->can('force_delete_collection::boy');
    }

    /**
     * Determine whether the user can permanently bulk delete.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->can('force_delete_any_collection::boy');
    }

    /**
     * Determine whether the user can restore.
     */
    public function restore(User $user, CollectionBoy $collectionBoy): bool
    {
        return $user->can('restore_collection::boy');
    }

    /**
     * Determine whether the user can bulk restore.
     */
    public function restoreAny(User $user): bool
    {
        return $user->can('restore_any_collection::boy');
    }

    /**
     * Determine whether the user can replicate.
     */
    public function replicate(User $user, CollectionBoy $collectionBoy): bool
    {
        return $user->can('replicate_collection::boy');
    }

    /**
     * Determine whether the user can reorder.
     */
    public function reorder(User $user): bool
    {
        return $user->can('reorder_collection::boy');
    }
}
