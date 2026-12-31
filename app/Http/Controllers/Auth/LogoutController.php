<?php

namespace App\Http\Controllers\Auth;

use App\Actions\Auth\LogoutAction;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LogoutController extends Controller
{
    public function __invoke(Request $request, LogoutAction $logoutAction): JsonResponse
    {
        $logoutAction->execute($request);

        return response()->json([
            'message' => 'Logged out',
        ]);
    }
}
