<?php

namespace Database\Seeders;

use App\Models\Profile;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Hard coded data
        $adminRole = Role::where('name', 'admin')->firstOrFail();
        $moderatorRole = Role::where('name', 'moderator')->firstOrFail();
        $memberRole = Role::where('name', 'member')->firstOrFail();

        $this->createHardCodedUsers($adminRole, 'admin', 'Example Admin');
        $this->createHardCodedUsers($moderatorRole, 'moderator', 'Example Mod');
        $this->createHardCodedUsers($memberRole, 'member', 'Example Mebmer');

        // Random Users
        User::factory()
            ->count(20)
            ->for($memberRole)
            ->has(Profile::factory(), 'profile')
            ->create();

    }

    // Create hardcoded users
    private function createHardCodedUsers(Role $role, string $username, string $displayName): User
    {
        // Find by the unique key, or start a new model
        $user = User::firstOrNew(['username' => $username]);

        $user->role_id = $role->id;
        $user->email = "{$username}@example.com";
        $user->password = Hash::make($username);
        $user->email_verified_at = $user->email_verified_at ?? now();
        $user->save();

        $user->profile()->updateOrCreate([], [
            'display_name' => $displayName,
            'location' => 'Swansea',
            'date_of_birth' => '2000-01-01',
            'bio' => "I am an example {$role->label}",
        ]);

        return $user;

    }
}
