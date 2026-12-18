<?php

namespace App\Policies;

use App\Models\Recipe;
use App\Models\User;

class RecipePolicy
{
    /**
     * A verified user can post a recipe
     */
    public function create(User $user): bool
    {
        return $user->hasVerifiedEmail();
    }

    /**
     * The owner or an admin can edit a recipe
     */
    public function update(User $user, Recipe $recipe): bool
    {
        return $recipe->user()->is($user) || $user->isAdmin();
    }

    /**
     * The owner or an admin can delete a recipe
     */
    public function delete(User $user, Recipe $recipe): bool
    {
        return $recipe->user()->is($user) || $user->isAdmin();
    }

    /**
     * Moderators and above can feature a recipe
     */
    public function feature(User $user, Recipe $recipe): bool
    {
        return $user->isModerator();
    }

    /**
     * Moderators and above can hide a recipe
     */
    public function hide(User $user, Recipe $recipe): bool
    {
        return $user->isModerator();
    }
}
