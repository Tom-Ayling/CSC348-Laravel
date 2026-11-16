<?php

namespace Database\Seeders;

use App\Models\Recipe;
use App\Models\User;
use Illuminate\Database\Seeder;

class BookmarkSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Hard coded data,
        $bookmarks = [
            'admin' => ['Beans and Cheese on Toast'],
            'member' => ['Beans and Cheese on Toast'],
        ];

        foreach ($bookmarks as $username => $titles) {
            $user = User::where('username', $username)->firstOrFail();

            // syncWithoutDetaching so rerunning doesn't duplicate rows, and bookmarks added elsewhere aren't removed
            $user->bookmarkedRecipes()->syncWithoutDetaching(
                Recipe::whereIn('title', $titles)->pluck('id')
            );
        }
        // Random bookmarks
        $this->seedRandomBookmarks();
    }

    /**
     * Give each user 0 to 5 random bookmarked recipes.
     */
    private function seedRandomBookmarks(): void
    {
        $recipes = Recipe::all();

        User::all()->each(function (User $user) use ($recipes) {
            // syncWithoutDetaching skips already bookmarked recipes, avoiding duplicate key errors
            $user->bookmarkedRecipes()->syncWithoutDetaching(
                $recipes->random(fake()->numberBetween(0, min(5, $recipes->count())))->pluck('id')
            );
        });
    }
}
