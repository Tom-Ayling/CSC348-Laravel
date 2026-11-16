<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        $this->call([
            RoleSeeder::class,
            UserSeeder::class,
            UnitSeeder::class,
            IngredientCategorySeeder::class,
            IngredientSeeder::class,
            TagSeeder::class,
            RecipeSeeder::class,
            CommentSeeder::class,
            FavouriteSeeder::class,
            BookmarkSeeder::class,

        ]);

    }
}
