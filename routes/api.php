<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Resources\UserResource;
use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the ApiServiceProvider within a group which
| is assigned the "api" middleware. Enjoy building your API!
|
*/

Route::prefix('v1')->group(function () {
    Route::prefix('auth')->group(function () {
        Route::post('/login', LoginController::class)->name('auth.login');
        Route::post('/logout', LogoutController::class)
            ->middleware('auth:sanctum')
            ->name('auth.logout');

        Route::get('/user', function (Request $request) {
            return response()->json([
                'user' => UserResource::make($request->user()),
            ]);
        })->middleware('auth:sanctum')->name('auth.user');
    });
});
