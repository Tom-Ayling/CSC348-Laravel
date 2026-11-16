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

    }
}
