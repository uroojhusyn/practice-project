<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    /**
     * List all users.
     */
    public function index(): View
    {
        $users = User::latest()->get();

        return view('admin.users.index', compact('users'));
    }

    /**
     * Show create form.
     */
    public function create(): View
    {
        return view('admin.users.create');
    }

    /**
     * Store a new user.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name'      => ['required', 'string', 'max:255'],
            'email'     => ['required', 'email', 'max:255', 'unique:users,email'],
            'user_type' => ['required', 'integer', Rule::in([User::TYPE_ADMIN, User::TYPE_USER])],
            'password'  => ['required', 'string', 'min:6'],
        ]);

        if ((int) $data['user_type'] === User::TYPE_ADMIN && User::where('user_type', User::TYPE_ADMIN)->exists()) {
            return back()
                ->withErrors(['user_type' => 'Only one Admin account is allowed.'])
                ->withInput();
        }

        User::create([
            'name'      => $data['name'],
            'email'     => $data['email'],
            'user_type' => (int) $data['user_type'],
            'password'  => $data['password'],
        ]);

        return redirect()->route('admin.users.index')
            ->with('status', 'User created successfully.');
    }

    /**
     * Show a single user.
     */
    public function show(User $user): View
    {
        return view('admin.users.show', compact('user'));
    }

    /**
     * Show edit form.
     */
    public function edit(User $user): View
    {
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Update an existing user.
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'name'      => ['required', 'string', 'max:255'],
            'email'     => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'user_type' => ['required', 'integer', Rule::in([User::TYPE_ADMIN, User::TYPE_USER])],
            'password'  => ['nullable', 'string', 'min:6'],
        ]);

        // Prevent changing own type away from admin
        if (Auth::id() === $user->id && (int) $data['user_type'] !== User::TYPE_ADMIN) {
            return back()
                ->withErrors(['user_type' => 'You cannot change your own role.'])
                ->withInput();
        }

        // If changing to admin, ensure no other admin exists
        if ((int) $data['user_type'] === User::TYPE_ADMIN
            && $user->user_type !== User::TYPE_ADMIN
            && User::where('user_type', User::TYPE_ADMIN)->exists()
        ) {
            return back()
                ->withErrors(['user_type' => 'Only one Admin account is allowed.'])
                ->withInput();
        }

        $user->name      = $data['name'];
        $user->email     = $data['email'];
        $user->user_type = (int) $data['user_type'];

        if (!empty($data['password'])) {
            $user->password = $data['password'];
        }

        $user->save();

        return redirect()->route('admin.users.index')
            ->with('status', 'User updated successfully.');
    }

    /**
     * Delete a user.
     */
    public function destroy(User $user): RedirectResponse
    {
        // Admin cannot delete themselves
        if (Auth::id() === $user->id) {
            return back()->withErrors(['delete' => 'You cannot delete your own account.']);
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('status', 'User deleted successfully.');
    }
}
