<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Show the Admin dashboard.
     */
    public function admin(): View
    {
        $users = User::latest()->get();

        return view('dashboard', [
            'title' => 'Admin Dashboard',
            'users' => $users,
        ]);
    }

    /**
     * Show the regular User dashboard.
     */
    public function user(): View
    {
        return view('dashboard', [
            'title' => 'User Dashboard',
        ]);
    }
}
