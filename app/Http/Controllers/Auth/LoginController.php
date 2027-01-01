<?php

namespace App\Http\Controllers\Auth;

use App\Actions\Auth\LoginAction;
use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Resources\UserResource;
use Illuminate\Http\JsonResponse;

class LoginController extends Controller
{
    public function __invoke(LoginRequest $request, LoginAction $loginAction): JsonResponse
    {
        $user = $loginAction->execute(
            email: $request->string('email')->toString(),
            password: $request->string('password')->toString(),
        );

        $token = $user->createToken('api-token')->plainTextToken;

        return ApiResponse::success(data: [
            'user' => UserResource::make($user),
            'accessToken' => $token,
        ]);
    }
}
