<?php

namespace Database\Factories;

use App\Models\Profile;
use Illuminate\Database\Eloquent\Factories\Factory;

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
            'profile_image' => fake()->optional()->imageUrl(256),
            'date_of_birth' => fake()->optional()->date(),
            'location' => fake()->optional()->randomElement(
                [
                    fake()->city(),
                    fake()->country(),
                    fake()->county(),
                ]),
            'bio' => fake()->optional()->text(),

        ];
    }
}
