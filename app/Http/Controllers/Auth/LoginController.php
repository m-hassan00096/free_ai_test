<?php

namespace App\Http\Controllers\Auth;

use App\Actions\Auth\LoginAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Resources\UserResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

class LoginController extends Controller
{
    public function __invoke(LoginRequest $request, LoginAction $loginAction): JsonResponse|RedirectResponse
    {
        $loginAction->execute(
            email: $request->string('email')->toString(),
            password: $request->string('password')->toString(),
        );

        $request->session()->regenerate();

        if (! $request->expectsJson()) {
            return redirect()->intended('/');
        }

        return response()->json([
            'user' => UserResource::make($request->user()),
        ]);
    }
}
