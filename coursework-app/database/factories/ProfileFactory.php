<?php

namespace Database\Factories;

use App\Models\Profile;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\File;

/**
 * @extends Factory<Profile>
 */
class ProfileFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {

        $avatar_dir = storage_path('app/public/avatars/');
        File::ensureDirectoryExists($avatar_dir);         // create Dir if it doesn't exist
        $existing_images = File::files($avatar_dir);      // Get existing files in avatar dir

        if (count($existing_images) >= 10) {
            $avatar = fake()->optional()->randomElement($existing_images)->getFilename();
        } else {
            $avatar = fake()->optional()->image($avatar_dir, 480, 480);
        }

        return [
            'display_name' => fake()->userName(),
            'avatar_path' => fake()->optional()->image($avatar_dir, 480, 480),
            'date_of_birth' => fake()->optional()->dateTimeBetween('-80 years', '-16 years'),
            'location' => fake()->optional()->randomElement(
                [
                    fake()->city(),
                    fake()->country(),
                    fake('en_GB')->county(),
                ]),
            'bio' => fake()->optional()->text(),

        ];
    }
}
