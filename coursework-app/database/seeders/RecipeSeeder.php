<?php

namespace Database\Seeders;

use App\Models\Ingredient;
use App\Models\Recipe;
use App\Models\Tag;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Http\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class RecipeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        // Hard Coded Data
        $recipes = [
            [
                'user' => 'member',
                'title' => 'Baked Potato',
                'description' => 'A simple Baked Potato with toppings',
                'prep_minutes' => 5,
                'cook_minutes' => 90,
                'servings' => 1,
                'featured_at' => null,
                'hidden_at' => null,
                'image' => 'baked-potato.jpg', // in seeder/images
                'tags' => ['Budget', 'Dinner', 'Vegetarian'],
                'ingredients' => [
                    ['potato', 1, 'whole', 'large'],
                    ['olive oil', 1, 'tsp', null],
                    ['salt', 1, 'pinch', null],
                    ['butter', 15, 'g', null],
                    ['black pepper', null, null, null],
                    ['baked beans', 200, 'g', null],
                    ['cheddar', 40, 'g', 'grated'],
                ],
                'steps' => [
                    '1. Turn the oven on to 200°C (180°C fan).',
                    '2. Wash the potato.',
                    '3. Prick the potato with a fork.',
                    '4. Rub with oil, salt and pepper.',
                    '5. Place directly onto the midle shelf of your oven.',
                    '6. Bake for 90 minutes until the skin is crisp.',
                    '7. Shortly before removing from the oven, heat the baked beans in a pan.',
                    '8. Remove the potato from the oven and cut open.',
                    '9. Add the butter, top with the beans and cheese.',
                ],
            ],
            [
                'user' => 'moderator',
                'title' => 'Beans and Cheese on Toast',
                'description' => 'A quick meal of beans and cheese on toast.',
                'prep_minutes' => 5,
                'cook_minutes' => 10,
                'servings' => 1,
                'featured_at' => now(),
                'hidden_at' => null,
                'image' => 'beans-and-cheese-on-toast.jpg', // in seeder/images
                'tags' => ['Budget', 'Lunch', 'Vegetarian', 'One-pot'],
                'ingredients' => [
                    ['bread', 2, 'slice', null],
                    ['baked beans', 200, 'g', null],
                    ['butter', 10, 'g', null],
                    ['black pepper', null, null, null],
                    ['cheddar', 30, 'g', 'grated'],
                ],
                'steps' => [
                    '1. Heat the baked beans in a saucepan.',
                    '2. While the beans are heating up, toast the bread.',
                    '3. Butter each slice of toast.',
                    '4. Pour the beans over the toast.',
                    '5. Sprinkle the grated cheddar over the beans.',
                    '6. Season with black pepper.',
                ],
            ],

        ];

        foreach ($recipes as $data) {
            $user = User::where('username', $data['user'])->firstOrFail();

            $recipe = $user->recipes()->firstOrNew(['title' => $data['title']]); // Through the relationship so user_id is set, finds the same recipe if rerun
            $recipe->url_slug = Str::slug($data['title']);                       // Make title URL friendly
            $recipe->description = $data['description'];
            $recipe->method = implode("\n", $data['steps']);
            $recipe->prep_minutes = $data['prep_minutes'];
            $recipe->cook_minutes = $data['cook_minutes'];
            $recipe->servings = $data['servings'];
            $recipe->featured_at = $data['featured_at'];
            $recipe->hidden_at = $data['hidden_at'];
            $recipe->image_path = $this->storeImage($data['image']);
            $recipe->save();

            // Sync instead of attach so that rerunning the seeder doesn't recreate the pivot
            $recipe->tags()->sync(
                Tag::whereIn('name', $data['tags'])->pluck('id')
            );

            // Detach then attach rather than sync, as sync matches on ingredient_id rerunning the seeder would merge ingredients that are listed more than once, and duplicate rows
            $recipe->ingredients()->detach();

            foreach ($data['ingredients'] as $index => [$name, $quantity, $unitAbbreviation, $preparation]) {
                $recipe->ingredients()->attach(
                    Ingredient::where('name', $name)->firstOrFail(),
                    [
                        'unit_id' => $unitAbbreviation ? Unit::where('abbreviation', $unitAbbreviation)->firstOrFail()->id : null, // null for "to taste"
                        'quantity' => $quantity,
                        'preparation' => $preparation,
                        'position' => $index + 1, // Order in list, taken from the array order
                    ],
                );
            }
        }

        // Factory seeded data, each recipe is by an already existing user, 3 will be featured, 2 will be hidden
        $users = User::all();
        Recipe::factory()->count(30)->recycle($users)->create();
        Recipe::factory()->count(3)->featured()->recycle($users)->create();
        Recipe::factory()->count(2)->hidden()->recycle($users)->create();

        // Used for testing pagination on user page
        $member = User::where('username', 'member')->firstOrFail();
        Recipe::factory()->count(30)->for($member)->create();

        // Random tags seeded here rather than in TagSeeder as tags needs recipes to exist.
        //
        Tag::factory()->count(10)->withRecipes()->create();
        Tag::factory()->count(5)->create();

    }

    /**
     * Copy an image from seeders/images into the public dir, return its stored path
     */
    private function storeImage(string $filename): string
    {
        return Storage::disk('public')->putFileAs(
            'recipes',
            new File(database_path("seeders/images/{$filename}")),
            $filename,
        );
    }
}
