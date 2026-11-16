<?php

namespace Database\Factories;

use App\Models\Ingredient;
use App\Models\Recipe;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Recipe>
 */
class RecipeFactory extends Factory
{
    /**
     * Slugs this factory has already used.
     *
     * @var array<int, string>
     */
    private static array $usedSlugs = [];

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'title' => fake()->sentence(),
            'url_slug' => fn (array $attributes) => $this->uniqueSlug($attributes['title']),
            'description' => fake()->optional()->paragraph(),
            'method' => $this->methodSteps(),
            'prep_minutes' => fake()->numberBetween(5, 60),
            'cook_minutes' => fake()->optional()->numberBetween(5, 240), // null for a no-cook recipe
            'servings' => fake()->numberBetween(1, 8),
            'image_path' => null,
            'featured_at' => null,
            'hidden_at' => null,
        ];
    }

    /**
     * Attach random existing tags and ingredients after the recipe is created.
     */
    public function configure(): static
    {
        return $this->afterCreating(function (Recipe $recipe) {
            $recipe->tags()->attach(
                Tag::inRandomOrder()->limit(fake()->numberBetween(1, 4))->pluck('id')
            );

            $ingredients = Ingredient::inRandomOrder()->limit(fake()->numberBetween(3, 10))->get();

            foreach ($ingredients as $index => $ingredient) {
                $toTaste = fake()->boolean(10); // Quantity and unit are both null for "to taste"

                $recipe->ingredients()->attach($ingredient, [
                    'unit_id' => $toTaste ? null : $ingredient->default_unit_id,
                    'quantity' => $toTaste ? null : fake()->randomFloat(2, 0.5, 500),
                    'preparation' => fake()->optional(0.3)->word(),
                    'position' => $index + 1, // Order in the ingredient list
                ]);
            }
        });
    }

    /**
     * Indicate that a moderator has featured the recipe.
     */
    public function featured(): static
    {
        return $this->state(fn (array $attributes) => [
            'featured_at' => fake()->dateTimeBetween('-1 month'),
        ]);
    }

    /**
     * Indicate that a moderator has hidden the recipe.
     */
    public function hidden(): static
    {
        return $this->state(fn (array $attributes) => [
            'hidden_at' => fake()->dateTimeBetween('-1 month'),
        ]);
    }

    /**
     * Numbered steps, one per line
     */
    private function methodSteps(): string
    {
        $steps = [];

        foreach (fake()->sentences(fake()->numberBetween(3, 8)) as $index => $sentence) {
            $steps[] = ($index + 1).'. '.$sentence; // Number from 1, not 0
        }

        return implode("\n", $steps);
    }

    /**
     * Slug the title, adding -1, -2, -3... if that slug already exists
     */
    private function uniqueSlug(string $title): string
    {
        $baseSlug = Str::slug($title);
        $slug = $baseSlug;
        $suffix = 1;

        while (in_array($slug, self::$usedSlugs) || Recipe::where('url_slug', $slug)->exists()) {
            $slug = "{$baseSlug}-{$suffix}";
            $suffix++;
        }

        self::$usedSlugs[] = $slug;

        return $slug;
    }
}
