<?php

namespace App\Policies\V1;

use App\Models\Product;
use App\Models\User;
use App\Permissions\V1\Abilities;
use Illuminate\Auth\Access\Response;

class ProductPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Product $product): bool
    {
        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Product $product): bool
    {
        // Broad ability: any product
        if ($user->tokenCan(Abilities::UpdateProduct)) {
            return true;
        }

        // "Own" ability: only a product the user owns
        if ($user->tokenCan(Abilities::UpdateOwnProduct)) {
            return $user->id === $product->user_id;
        }

        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Product $product): bool
    {
        // Broad ability: any product
        if ($user->tokenCan(Abilities::DeleteProduct)) {
            return true;
        }

        // "Own" ability: only a product the user owns
        if ($user->tokenCan(Abilities::DeleteOwnProduct)) {
            return $user->id === $product->user_id;
        }

        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Product $product): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Product $product): bool
    {
        return false;
    }

    public function store(User $user): bool
    {
        return $user->tokenCan(Abilities::CreateProduct)
            || $user->tokenCan(Abilities::CreateOwnProduct);
    }

    public function replace(User $user, Product $product): bool
    {
        return $user->tokenCan(Abilities::ReplaceProduct);
    }
}
