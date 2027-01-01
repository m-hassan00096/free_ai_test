<?php

namespace App\Http\Controllers;

use App\Actions\Users\CreateUserAction;
use App\Actions\Users\DeleteUserAction;
use App\Actions\Users\UpdateUserAction;
use App\Enums\HttpStatusCode;
use App\Helpers\ApiResponse;
use App\Http\Requests\Users\StoreUserRequest;
use App\Http\Requests\Users\UpdateUserRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class UsersController extends Controller
{
    /**
     * List all users (paginated).
     */
    public function index(): JsonResponse
    {
        $users = User::query()
            ->select('id', 'name', 'email')
            ->paginate(15);

        return ApiResponse::success(data: [
            'items' => UserResource::collection($users->items()),
            'pagination' => [
                'total' => $users->total(),
                'perPage' => $users->perPage(),
                'currentPage' => $users->currentPage(),
                'lastPage' => $users->lastPage(),
                'from' => $users->firstItem(),
                'to' => $users->lastItem(),
            ],
        ]);
    }

    /**
     * Store a new user.
     */
    public function store(StoreUserRequest $request, CreateUserAction $createUserAction): JsonResponse
    {
        $createUserAction->execute($request->validated());

        return ApiResponse::success(
            message: 'user has been created!',
            status: HttpStatusCode::CREATED,
        );
    }

    /**
     * Show a single user.
     */
    public function show(User $user): JsonResponse
    {
        return ApiResponse::success(data: UserResource::make($user));
    }

    /**
     * Update a user (password optional).
     */
    public function update(UpdateUserRequest $request, User $user, UpdateUserAction $updateUserAction): JsonResponse
    {
        $updateUserAction->execute($user, $request->validated());

        return ApiResponse::success(message: 'user has been updated!');
    }

    /**
     * Delete a user.
     */
    public function destroy(User $user, DeleteUserAction $deleteUserAction): JsonResponse
    {
        $deleteUserAction->execute($user);

        return ApiResponse::success(message: 'user has been deleted!');
    }
}
