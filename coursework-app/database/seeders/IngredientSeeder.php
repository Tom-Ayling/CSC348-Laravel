<?php

namespace Database\Seeders;

use App\Models\Ingredient;
use App\Models\IngredientCategory;
use App\Models\Unit;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class IngredientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Hard Coded Data
        $ingredients = [
            ['name' => 'plain flour', 'unit' => 'g', 'categories' => ['Baking', 'Grains']],
            ['name' => 'egg', 'unit' => 'whole', 'categories' => ['Eggs and Dairy']],
            ['name' => 'water', 'unit' => 'ml', 'categories' => []],
            ['name' => 'puff pastry', 'unit' => 'cm', 'categories' => ['Baking']], // e.g a 20cm sheet of pastry
            ['name' => 'bread', 'unit' => 'slice', 'categories' => ['Baking', 'Grains']],
            ['name' => 'potato', 'unit' => 'whole', 'categories' => ['Vegetables']],
            ['name' => 'baked beans', 'unit' => 'g', 'categories' => ['Pulses', 'Legumes']],
            ['name' => 'butter', 'unit' => 'g', 'categories' => ['Eggs and Dairy', 'Fats']],
            ['name' => 'cheddar', 'unit' => 'g', 'categories' => ['Eggs and Dairy']],
            ['name' => 'olive oil', 'unit' => 'tbsp', 'categories' => ['Oils']],
            ['name' => 'salt', 'unit' => 'pinch', 'categories' => ['Spices']],
            ['name' => 'black pepper', 'unit' => 'pinch', 'categories' => ['Spices']],
        ];

        foreach ($ingredients as $data) {
            $ingredient = Ingredient::firstOrNew(['name' => $data['name']]);
            $ingredient->url_slug = Str::slug($data['name']); // Makes name URL friendly
            $ingredient->defaultUnit()->associate(
                Unit::where('abbreviation', $data['unit'])->firstOrFail() // Stops the seeder if the unit doesn't exist
            );
            $ingredient->save();

            // Sync instead of attach so that rerunning the seeder doesn't recreate the pivot
            $ingredient->categories()->sync(
                IngredientCategory::whereIn('name', $data['categories'])->pluck('id')
            );
        }

        // Factory seeded random data,includes Ingredient category random seeders
        // since withIngredients() relies on ingredients existing

        // Random ingredients with random hard coded categories
        Ingredient::factory()->count(20)->withCategories()->create();

        // Random categories with random existing ingredients
        IngredientCategory::factory()->count(5)->withIngredients()->create();

        // Random ingredients that don't yet belong to any category
        Ingredient::factory()->count(5)->create();
        // Random categories that don't yet have any ingredients
        IngredientCategory::factory()->count(2)->create();

    }
}
