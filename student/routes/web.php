<?php

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\Rule;

Route::get('/', function () {
    $users = User::latest()->take(10)->get();
    $hasAdmin = User::where('user_type', User::TYPE_ADMIN)->exists();
    return view('welcome', compact('users', 'hasAdmin'));
})->name('home');

Route::post('/login', function (Request $request) {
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
})->name('login');

Route::post('/signup', function (Request $request) {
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
})->name('signup');

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('home');
})->name('logout');

Route::middleware(['auth', 'user_type:' . User::TYPE_ADMIN])->group(function () {
    Route::get('/admin/dashboard', function () {
        $users = User::latest()->get();
        return view('dashboard', [
            'title' => 'Admin Dashboard',
            'users' => $users,
        ]);
    })->name('admin.dashboard');
});

Route::middleware(['auth', 'user_type:' . User::TYPE_USER])->group(function () {
    Route::get('/user/dashboard', function () {
        return view('dashboard', [
            'title' => 'User Dashboard',
        ]);
    })->name('user.dashboard');
});
