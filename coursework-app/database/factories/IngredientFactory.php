<?php

namespace Database\Factories;

use App\Models\Ingredient;
use App\Models\IngredientCategory;
use App\Models\Unit;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Ingredient>
 */
class IngredientFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'default_unit_id' => fn () => Unit::inRandomOrder()->firstOrFail()->id, // Units are seeded from a fixed list, so picks an existing one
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
     *  Make it so the ingredient belongs to some random existing categories.
     */
    public function withCategories(int $min = 1, int $max = 3): static
    {
        return $this->afterCreating(function (Ingredient $ingredient) use ($min, $max) {
            $ingredient->categories()->attach(
                IngredientCategory::inRandomOrder()->limit(fake()->numberBetween($min, $max))->pluck('id')
            );
        });
    }
}
