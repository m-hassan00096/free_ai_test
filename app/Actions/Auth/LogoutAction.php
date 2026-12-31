<?php

namespace App\Actions\Auth;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LogoutAction
{
    public function execute(Request $request): void
    {
        $request->user()?->currentAccessToken()?->delete();

        Auth::forgetGuards();
    }
}
