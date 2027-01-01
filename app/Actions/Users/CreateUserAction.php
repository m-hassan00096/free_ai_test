<?php

namespace App\Actions\Users;

use App\Models\User;

class CreateUserAction
{
    /**
     * Create a new user. The password is hashed by the model's `hashed` cast.
     *
     * @param  array{name: string, email: string, password: string}  $data
     */
    public function execute(array $data): User
    {
        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
        ]);
    }
}
