<?php

namespace Database\Seeders;

use App\Models\IngredientCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class IngredientCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Hard coded data
        $categories = [
            'Fruits',
            'Vegetables',
            'Meat',
            'Seafood',
            'Eggs and Dairy',
            'Pulses',
            'Legumes',
            'Nuts',
            'Seeds',
            'Herbs',
            'Spices',
            'Sauces',
            'Oils',
            'Fats',
            'Grains',
            'Baking',
        ];

        foreach ($categories as $name) {
            IngredientCategory::updateOrCreate(
                ['name' => $name],
                ['url_slug' => Str::slug($name)], // Makes name url friendly
            );
        }

        // Random categories seeded in IngredientSeeder, as withIngredients() needs ingredients to exist
    }
}
