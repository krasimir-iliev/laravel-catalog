<?php

namespace App\Policies;

use App\Models\Brand;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class BrandPolicy
{
    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Brand $brand): bool
    {
        return ($user->is_admin || $user->id === $brand->user_id) && !$brand->trashed();
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Brand $brand): bool
    {
        return ($user->is_admin || $user->id === $brand->user_id) && !$brand->trashed();
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Brand $brand): bool
    {
        return ($user->is_admin || $user->id === $brand->user_id) && $brand->trashed();
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Brand $brand): bool
    {
        return ($user->is_admin || $user->id === $brand->user_id) && $brand->trashed();
    }
}
