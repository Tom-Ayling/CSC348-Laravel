<?php

namespace Database\Factories;

use App\Models\Ingredient;
use App\Models\IngredientCategory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<IngredientCategory>
 */
class IngredientCategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [

            'name' => fake()->unique()->words(fake()->numberBetween(1, 3), true),
            'url_slug' => $this->generateSlug(...),

        ];
    }

    /**
     * make the name URL friendly
     *
     * @param  array<string,mixed>  $attributes
     */
    private function generateSlug(array $attributes): string
    {
        return Str::slug($attributes['name']);
    }

    /**
     *  Make it so the category has some random existing ingredients.
     */
    public function withIngredients(int $min = 2, int $max = 6): static
    {
        return $this->afterCreating(function (IngredientCategory $category) use ($min, $max) {
            $category->ingredients()->attach(
                Ingredient::inRandomOrder()->limit(fake()->numberBetween($min, $max))->pluck('id')
            );
        });
    }
}
