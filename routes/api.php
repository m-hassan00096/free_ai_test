<?php

use App\Helpers\ApiResponse;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\UsersController;
use App\Http\Resources\UserResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes (versioned)
|--------------------------------------------------------------------------
|
| All API routes live under the built-in `api` group, so they are
| reachable as `http://your-app.com/api/...`. We add an explicit
| `v1` prefix to give a clear, versioned URL pattern.
|
*/

Route::prefix('v1')->group(function () {
    Route::prefix('auth')->group(function () {
        Route::post('/login', LoginController::class)->name('auth.login');
        Route::post('/logout', LogoutController::class)
            ->middleware('auth:sanctum')
            ->name('auth.logout');

        Route::get('/user', function (Request $request) {
            return ApiResponse::success(data: [
                'user' => UserResource::make($request->user()),
            ]);
        })->middleware('auth:sanctum')->name('auth.user');
    });

    Route::prefix('users')->group(function () {
        Route::get('/', [UsersController::class, 'index'])
            ->name('users.index');
        Route::post('/', [UsersController::class, 'store'])
            ->name('users.store');
        Route::get('/{user}', [UsersController::class, 'show'])
            ->name('users.show');
        Route::put('/{user}', [UsersController::class, 'update'])
            ->name('users.update');
        Route::delete('/{user}', [UsersController::class, 'destroy'])
            ->name('users.destroy');
    });
});
