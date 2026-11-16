<?php

namespace Database\Seeders;

use App\Models\Tag;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TagSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Hard coded data
        $tags = [
            'Vegetarian' => 'No meat or fish',
            'Vegan' => 'No animal products',
            'Breakfast' => null,
            'Lunch' => null,
            'Dinner' => null,
            'Italian' => null,
            'Indian' => null,
            'Quick' => '30 minutes or less',
            'One-pot' => 'Cooked in a single pan or pot',
            'Budget' => 'Made with cheap, everyday ingredients',
        ];

        foreach ($tags as $name => $description) {
            Tag::updateOrCreate(
                ['name' => $name],
                [
                    'url_slug' => Str::slug($name), // Make the name URL Friendly
                    'description' => $description,
                ],
            );
        }

        // Random factory seeded tags, done in RecipeSeeder as they rely on recipes existing
    }
}
