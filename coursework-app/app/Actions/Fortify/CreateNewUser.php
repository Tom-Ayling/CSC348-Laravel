<?php

namespace App\Actions\Fortify;

use App\Concerns\PasswordValidationRules;
use App\Concerns\ProfileValidationRules;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules, ProfileValidationRules;

    /**
     * Validate and create a newly registered user.
     *
     * @param  array<string, string>  $input
     */
    public function create(array $input): User
    {
        Validator::make($input, [
            ...$this->profileRules(),
            'display_name' => $this->displayNameRules(),
            'password' => $this->passwordRules(),
        ])->validate();

        DB::beginTransaction();
        try {
            $user = new User([
                'username' => $input['username'],
                'email' => $input['email'],
                'password' => $input['password'],
            ]);

            $user->role()->associate(Role::where('is_default', true)->firstOrFail());
            $user->save();
            $user->profile()->create(['display_name' => $input['display_name']]);

            DB::commit();

            return $user;

        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }

    }
}
