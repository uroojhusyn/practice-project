<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * GET /api/admin/users
     * List all users.
     */
    public function index(): JsonResponse
    {
        $users = User::latest()->get();

        return response()->json([
            'users' => UserResource::collection($users),
        ]);
    }

    /**
     * POST /api/admin/users
     * Create a new user.
     */
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name'      => ['required', 'string', 'max:255'],
            'email'     => ['required', 'email', 'max:255', 'unique:users,email'],
            'password'  => ['required', 'string', 'min:6'],
            'user_type' => ['required', 'integer', Rule::in([User::TYPE_ADMIN, User::TYPE_USER])],
        ]);

        if ((int) $data['user_type'] === User::TYPE_ADMIN
            && User::where('user_type', User::TYPE_ADMIN)->exists()
        ) {
            return response()->json(['message' => 'Only one Admin account is allowed.'], 422);
        }

        $user = User::create([
            'name'      => $data['name'],
            'email'     => $data['email'],
            'password'  => $data['password'],
            'user_type' => (int) $data['user_type'],
        ]);

        return response()->json([
            'message' => 'User created successfully.',
            'user'    => new UserResource($user),
        ], 201);
    }

    /**
     * GET /api/admin/users/{user}
     * Show a single user.
     */
    public function show(User $user): JsonResponse
    {
        return response()->json([
            'user' => new UserResource($user),
        ]);
    }

    /**
     * PUT /api/admin/users/{user}
     * Update a user.
     */
    public function update(Request $request, User $user): JsonResponse
    {
        $data = $request->validate([
            'name'      => ['required', 'string', 'max:255'],
            'email'     => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password'  => ['nullable', 'string', 'min:6'],
            'user_type' => ['required', 'integer', Rule::in([User::TYPE_ADMIN, User::TYPE_USER])],
        ]);

        if ($request->user()->id === $user->id && (int) $data['user_type'] !== User::TYPE_ADMIN) {
            return response()->json(['message' => 'You cannot change your own role.'], 422);
        }

        if ((int) $data['user_type'] === User::TYPE_ADMIN
            && $user->user_type !== User::TYPE_ADMIN
            && User::where('user_type', User::TYPE_ADMIN)->exists()
        ) {
            return response()->json(['message' => 'Only one Admin account is allowed.'], 422);
        }

        $user->name      = $data['name'];
        $user->email     = $data['email'];
        $user->user_type = (int) $data['user_type'];
        if (! empty($data['password'])) {
            $user->password = $data['password'];
        }
        $user->save();

        return response()->json([
            'message' => 'User updated successfully.',
            'user'    => new UserResource($user),
        ]);
    }

    /**
     * DELETE /api/admin/users/{user}
     * Delete a user.
     */
    public function destroy(Request $request, User $user): JsonResponse
    {
        if ($request->user()->id === $user->id) {
            return response()->json(['message' => 'You cannot delete your own account.'], 422);
        }

        $user->delete();

        return response()->json(['message' => 'User deleted successfully.']);
    }
}
