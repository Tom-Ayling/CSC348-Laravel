<?php

namespace Database\Factories;

use App\Models\Comment;
use App\Models\Recipe;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Comment>
 */
class CommentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'parent_id' => null,                  // A top-level comment before recipe_id as recipeId() reads it
            'recipe_id' => $this->recipeId(...),
            'comment_text' => fake()->paragraph(),
        ];
    }

    /**
     * Indicate that the comment is a reply to the given comment, on the same recipe.
     */
    public function replyTo(Comment $parent): static
    {
        return $this->state(fn (array $attributes) => [
            'parent_id' => $parent->id,
            'recipe_id' => $parent->recipe_id,
        ]);
    }

    /**
     * Indicate that the comment's author has deleted their account.
     */
    public function fromDeletedUser(): static
    {
        return $this->state(fn (array $attributes) => [
            'user_id' => null,
        ]);
    }

    /**
     * The parent's recipe for a reply, as the database can't check they match, otherwise a new or recycled recipe.
     * withTrashed as replies to soft deleted comments are allowed.
     *
     * @param  array<string, mixed>  $attributes
     */
    private function recipeId(array $attributes): int|RecipeFactory
    {
        if ($attributes['parent_id']) {
            return Comment::withTrashed()->findOrFail($attributes['parent_id'])->recipe_id;
        }

        return Recipe::factory();
    }
}
