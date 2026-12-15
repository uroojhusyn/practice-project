<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Admin dashboard — only reachable via ['auth', 'admin'] middleware.
     */
    public function admin(): View
    {
        $users        = User::latest()->get();
        $articleStats = [
            'total'    => Article::count(),
            'pending'  => Article::where('status', Article::STATUS_PENDING)->count(),
            'approved' => Article::where('status', Article::STATUS_APPROVED)->count(),
            'rejected' => Article::where('status', Article::STATUS_REJECTED)->count(),
        ];

        return view('admin.dashboard', compact('users', 'articleStats'));
    }

    /**
     * User dashboard — only reachable via ['auth', 'user'] middleware.
     */
    public function user(): View
    {
        $articles = Auth::user()->articles()->latest()->get();

        return view('user.dashboard', compact('articles'));
    }
}
