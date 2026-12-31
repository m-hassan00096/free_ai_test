<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;

class UsersController extends Controller
{
    /**
     * List all users (paginated).
     *
     * Returns:
     * {
     *   "data": [{id, name, email}, ...],
     *   "pagination": {
     *     "total": 123,
     *     "per_page": 15,
     *     "current_page": 1,
     *     "last_page": 5,
     *     "from": 1,
     *     "to": 15
     *   }
     * }
     */
    public function index(): JsonResponse
    {
        $users = User::select('id', 'name', 'email')
            ->paginate(15);

        return response()->json([
            'data' => $users->items(),
            'pagination' => [
                'total'            => $users->total(),
                'per_page'         => $users->perPage(),
                'current_page'     => $users->currentPage(),
                'last_page'        => $users->lastPage(),
                'from'             => $users->firstItem(),
                'to'               => $users->lastItem(),
            ]
        ]);
    }

    /**
     * Store a new user.
     *
     * Input: { name, email, password }
     * Returns: { message: "user has been created!", data: null }
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        return response()->json([
            'message' => 'user has been created!',
            'data' => null
        ], 201);
    }

    /**
     * Show a single user.
     *
     * Returns: { message: "", data: {id, name, email} }
     */
    public function show(User $user): JsonResponse
    {
        return response()->json([
            'message' => '',
            'data' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
            ]
        ]);
    }

    /**
     * Update a user (password optional).
     *
     * Returns the same shape as store.
     */
    public function update(Request $request, User $user): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|string|email|max:255|unique:users,email,'.$user->id,
            'password' => 'sometimes|string|min:8',
        ]);

        if (array_key_exists('name', $validated))    $user->name = $validated['name'];
        if (array_key_exists('email', $validated)) $user->email = $validated['email'];
        if (array_key_exists('password', $validated)) $user->password = Hash::make($validated['password']);
        $user->save();

        return response()->json([
            'message' => 'user has been created!',
            'data' => null
        ]);
    }

    /**
     * Delete a user.
     *
     * Returns: { message: "user has been deleted!", data: null }
     */
    public function destroy(User $user): JsonResponse
    {
        $user->delete();

        return response()->json([
            'message' => 'user has been deleted!',
            'data' => null
        ]);
    }
}