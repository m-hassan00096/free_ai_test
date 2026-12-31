<?php

namespace App\Http\Controllers\Auth;

use App\Actions\Auth\LogoutAction;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LogoutController extends Controller
{
    public function __invoke(Request $request, LogoutAction $logoutAction): JsonResponse|RedirectResponse
    {
        $logoutAction->execute($request);

        if (! $request->expectsJson()) {
            return redirect('/');
        }

        return response()->json([
            'message' => 'Logged out',
        ]);
    }
}
