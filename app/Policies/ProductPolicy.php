<?php

namespace App\Policies;

use App\Models\Product;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ProductPolicy
{
    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Product $product): bool
    {
        return ($user->is_admin || $user->id === $product->user_id) && !$product->trashed();
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Product $product): bool
    {
        return ($user->is_admin || $user->id === $product->user_id) && !$product->trashed();
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Product $product): bool
    {
        return ($user->is_admin || $user->id === $product->user_id) && $product->trashed();
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Product $product): bool
    {
        return ($user->is_admin || $user->id === $product->user_id) && $product->trashed();
    }
}
