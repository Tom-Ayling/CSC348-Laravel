<?php

namespace Database\Factories;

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
     * @param  array<int,mixed>  $attributes
     */
    private function generateSlug(array $attributes): string
    {
        return Str::slug($attributes['name']);
    }
}
