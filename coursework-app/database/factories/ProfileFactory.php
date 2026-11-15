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
        return [
            'display_name' => fake()->userName(),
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
        $avatar_dir = storage_path('app/public/avatars');
        File::ensureDirectoryExists($avatar_dir);
        $existing_images = File::files($avatar_dir);

        if (count($existing_images) >= 10) {
            $filename = fake()->randomElement($existing_images)->getFilename();
        } else {
            $filename = basename(fake()->image($avatar_dir, 480, 480));
        }

        return "avatars/{$filename}";
    }
}
