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
    }
}
