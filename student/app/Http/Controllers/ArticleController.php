<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ArticleController extends Controller
{
    /**
     * Show all articles by the logged-in user.
     */
    public function index(): View
    {
        $articles = Auth::user()->articles()->latest()->get();

        return view('articles.index', compact('articles'));
    }

    /**
     * Show create form.
     */
    public function create(): View
    {
        return view('articles.create');
    }

    /**
     * Store a new article (status = pending).
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'body'  => ['required', 'string', 'min:10'],
        ]);

        Auth::user()->articles()->create([
            'title'  => $data['title'],
            'body'   => $data['body'],
            'status' => Article::STATUS_PENDING,
        ]);

        return redirect()->route('articles.index')
            ->with('status', 'Article submitted! It is pending admin approval.');
    }

    /**
     * Show a single article (must belong to logged-in user).
     */
    public function show(Article $article): View
    {
        // Users can only view their own articles
        abort_if($article->user_id !== Auth::id(), 403);

        return view('articles.show', compact('article'));
    }

    /**
     * Show edit form (only pending articles can be edited).
     */
    public function edit(Article $article): View
    {
        abort_if($article->user_id !== Auth::id(), 403);
        abort_if(! $article->isPending(), 403, 'Only pending articles can be edited.');

        return view('articles.edit', compact('article'));
    }

    /**
     * Update article.
     */
    public function update(Request $request, Article $article): RedirectResponse
    {
        abort_if($article->user_id !== Auth::id(), 403);
        abort_if(! $article->isPending(), 403, 'Only pending articles can be edited.');

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'body'  => ['required', 'string', 'min:10'],
        ]);

        $article->update($data);

        return redirect()->route('articles.index')
            ->with('status', 'Article updated successfully.');
    }

    /**
     * Delete article (only own + pending).
     */
    public function destroy(Article $article): RedirectResponse
    {
        abort_if($article->user_id !== Auth::id(), 403);

        $article->delete();

        return redirect()->route('articles.index')
            ->with('status', 'Article deleted.');
    }
}
