<?php

namespace App\Actions\Users;

use App\Models\User;

class DeleteUserAction
{
    /**
     * Delete the given user.
     */
    public function execute(User $user): void
    {
        $user->delete();
    }
}
