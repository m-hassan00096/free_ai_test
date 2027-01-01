<?php

namespace App\Actions\Users;

use App\Models\User;

class UpdateUserAction
{
    /**
     * Update a user with the given attributes. A provided password is
     * hashed by the model's `hashed` cast.
     *
     * @param  array{name?: string, email?: string, password?: string}  $data
     */
    public function execute(User $user, array $data): User
    {
        $user->fill($data);
        $user->save();

        return $user;
    }
}
