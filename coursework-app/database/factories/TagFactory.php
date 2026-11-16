<?php

namespace Database\Factories;

use App\Models\Recipe;
use App\Models\Tag;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Tag>
 */
class TagFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->words(fake()->numberBetween(1, 2), true),
            'url_slug' => $this->generateSlug(...),
            'description' => fake()->optional()->sentence(),
        ];
    }

    /**
     * Make it so the tag is on some random existing recipes.
     */
    public function withRecipes(int $min = 1, int $max = 5): static
    {
        return $this->afterCreating(function (Tag $tag) use ($min, $max) {
            $tag->recipes()->attach(
                Recipe::inRandomOrder()->limit(fake()->numberBetween($min, $max))->pluck('id')
            );
        });
    }

    /**
     * make the name URL friendly
     *
     * @param  array<string, mixed>  $attributes
     */
    private function generateSlug(array $attributes): string
    {
        return Str::slug($attributes['name']);
    }
}
