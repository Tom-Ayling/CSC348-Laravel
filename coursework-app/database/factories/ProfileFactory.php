<?php

namespace Database\Factories;

use App\Models\Profile;
use App\Models\User;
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
        return [
            'user_id' => User::factory(),
            'display_name' => fake()->name(),
            'avatar_path' => fake()->boolean(70) ? $this->avatarPath() : null,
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

    /**
     * Generates up to 10 avatar images, then randomly reuses existing images.
     * Done to avoid unnecessary image generation and storage when seeding
     * large numbers of profiles, or repeatedly reseeding.
     */
    private function avatarPath(): ?string
    {
        $avatarDir = storage_path('app/public/avatars');
        File::ensureDirectoryExists($avatarDir);
        $existingImages = File::files($avatarDir);

        if (count($existingImages) >= 10) {
            $filename = fake()->randomElement($existingImages)->getFilename();
        } else {
            $filename = basename(fake()->image($avatarDir, 480, 480));
        }

        return "avatars/{$filename}";
    }
}
