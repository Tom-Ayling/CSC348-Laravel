<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [

            [
                'name' => 'member',
                'label' => 'Member',
                'description' => 'A standard user, can create and comment on recipes and favourite them',
                'level' => 1000,
                'is_default' => true,
            ],
            [
                'name' => 'moderator',
                'label' => 'Moderator',
                'description' => 'Can remove comments and recipes, and hide or feature a recipe',
                'level' => 2000,
                'is_default' => false,
            ],
            [
                'name' => 'admin',
                'label' => 'Admin',
                'description' => 'Full access and rights, can manage users and roles',
                'level' => 60000,
                'is_default' => false,
            ],

        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(['name' => $role['name']], $role);     // If the seeder is rerun will update the references instead of trying to recreate them and causing a unique violation
        }

    }
}
