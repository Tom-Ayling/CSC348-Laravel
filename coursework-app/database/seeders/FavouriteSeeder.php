<?php

namespace Database\Seeders;

use App\Models\Recipe;
use App\Models\User;
use Illuminate\Database\Seeder;

class FavouriteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Hard coded data
        $favourites = [
            'admin' => ['Baked Potato', 'Beans and Cheese on Toast'],
            'moderator' => ['Baked Potato'],
            'member' => ['Beans and Cheese on Toast'],
        ];

        foreach ($favourites as $username => $titles) {
            $user = User::where('username', $username)->firstOrFail();

            // syncWithoutDetaching so rerunning doesn't duplicate rows, and favourites added elsewhere aren't removed
            $user->favouriteRecipes()->syncWithoutDetaching(
                Recipe::whereIn('title', $titles)->pluck('id')
            );
        }

        // Random data
        $this->seedRandomFavourites();
    }

    /**
     * Give each user 0 to 5 random favourite recipes.
     */
    private function seedRandomFavourites(): void
    {
        $recipes = Recipe::all();

        User::all()->each(function (User $user) use ($recipes) {
            // syncWithoutDetaching skips already favourited recipes, avoiding duplicate key errors
            $user->favouriteRecipes()->syncWithoutDetaching(
                $recipes->random(fake()->numberBetween(0, min(5, $recipes->count())))->pluck('id'));
        });
    }
}
