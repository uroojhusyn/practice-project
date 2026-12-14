<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ArticleController extends Controller
{
    /**
     * List all articles with filter support.
     */
    public function index(Request $request): View
    {
        $filter   = $request->query('status', 'all');
        $query    = Article::with('user')->latest();

        if (in_array($filter, [Article::STATUS_PENDING, Article::STATUS_APPROVED, Article::STATUS_REJECTED])) {
            $query->where('status', $filter);
        }

        $articles = $query->get();
        $counts   = [
            'all'      => Article::count(),
            'pending'  => Article::where('status', Article::STATUS_PENDING)->count(),
            'approved' => Article::where('status', Article::STATUS_APPROVED)->count(),
            'rejected' => Article::where('status', Article::STATUS_REJECTED)->count(),
        ];

        return view('admin.articles.index', compact('articles', 'filter', 'counts'));
    }

    /**
     * Show a single article.
     */
    public function show(Article $article): View
    {
        $article->load('user');

        return view('admin.articles.show', compact('article'));
    }

    /**
     * Approve an article.
     */
    public function approve(Article $article): RedirectResponse
    {
        $article->update([
            'status'     => Article::STATUS_APPROVED,
            'admin_note' => null,
        ]);

        return back()->with('status', "Article \"{$article->title}\" approved.");
    }

    /**
     * Reject an article with optional note.
     */
    public function reject(Request $request, Article $article): RedirectResponse
    {
        $data = $request->validate([
            'admin_note' => ['nullable', 'string', 'max:500'],
        ]);

        $article->update([
            'status'     => Article::STATUS_REJECTED,
            'admin_note' => $data['admin_note'] ?? null,
        ]);

        return back()->with('status', "Article \"{$article->title}\" rejected.");
    }
}
