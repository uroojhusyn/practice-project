<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Show the login/signup welcome screen.
     */
    public function index(): View
    {
        $hasAdmin = User::where('user_type', User::TYPE_ADMIN)->exists();

        return view('welcome', compact('hasAdmin'));
    }

    /**
     * Authenticate an existing user.
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $user = Auth::user();
            $target = $user->isAdmin() ? 'admin.dashboard' : 'user.dashboard';

            return redirect()->route($target)->with('status', 'Logged in as ' . $user->typeLabel() . '.');
        }

        return back()->withErrors([
            'email' => 'Invalid email or password.',
        ])->withInput();
    }

    /**
     * Register a new user or admin (at most one admin allowed).
     */
    public function signup(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'user_type' => ['required', 'integer', Rule::in([User::TYPE_ADMIN, User::TYPE_USER])],
            'password' => ['required', 'string', 'min:6'],
        ]);

        if ((int) $data['user_type'] === User::TYPE_ADMIN && User::where('user_type', User::TYPE_ADMIN)->exists()) {
            return back()->withErrors([
                'user_type' => 'Only one Admin account is allowed.',
            ])->withInput();
        }

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'user_type' => (int) $data['user_type'],
            'password' => $data['password'],
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        $target = $user->isAdmin() ? 'admin.dashboard' : 'user.dashboard';

        return redirect()->route($target)->with('status', 'Account created as ' . $user->typeLabel() . '.');
    }

    /**
     * Log out the current user.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
