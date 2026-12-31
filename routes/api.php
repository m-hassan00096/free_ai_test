<?php

use Illuminate\\Support\\Facades\\Route;
use App\\Http\\Controllers\\Auth\\LoginController;
use App\\Http\\Controllers\\Auth\\LogoutController;
use App\\Http\\Resources\\UserResource;
use Illuminate\\Http\\Request;
use Illuminate\\Support\\Facades\\Route;

/*
|--------------------------------------------------------------------------
| API Routes (versioned)
|--------------------------------------------------------------------------
|\n| All API routes live under the built-in `api` group, so they are\n|\ reachable as `http://your-app.com/api/...`.  We add an explicit\n| `v1` prefix to give a clear, versioned URL pattern.\n*/\n\nRoute::prefix('v1')->group(function () {\n    Route::prefix('auth')->group(function () {\n        Route::post('/login', LoginController::class)->name('auth.login');\n        Route::post('/logout', LogoutController::class)\n            ->middleware('auth:sanctum')\n            ->name('auth.logout');\n\n        Route::get('/user', function (Request $request) {\n            return response()->json([\n                'user' => UserResource::make($request->user()),\n            ]);\n        })->middleware('auth:sanctum')->name('auth.user');\n    });\n\n    Route::prefix('users')->group(function () {\n        Route::get('/', [\\App\\Http\\Controllers\\UsersController::class, 'index'])\n            ->name('users.index');\n        Route::post('/', [\\App\\Http\\Controllers\\UsersController::class, 'store'])\n            ->name('users.store');\n        Route::get('/{id}', [\\App\\Http\\Controllers\\UsersController::class, 'show'])\n            ->name('users.show');\n        Route::put('/{id}', [\\App\\Http\\Controllers\\UsersController::class, 'update'])\n            ->name('users.update');\n        Route::delete('/{id}', [\\App\\Http\\Controllers\\UsersController::class, 'destroy'])\n            ->name('users.destroy');\n    });\n});\n",