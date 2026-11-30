<?php

namespace App\Policies;

use App\Models\Model;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ModelPolicy
{
    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Model $model): bool
    {
        return ($user->is_admin || $user->id === $model->user_id) && !$model->trashed();
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Model $model): bool
    {
        return ($user->is_admin || $user->id === $model->user_id) && !$model->trashed();
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Model $model): bool
    {
        return ($user->is_admin || $user->id === $model->user_id) && $model->trashed();
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Model $model): bool
    {
        return ($user->is_admin || $user->id === $model->user_id) && $model->trashed();
    }
}
