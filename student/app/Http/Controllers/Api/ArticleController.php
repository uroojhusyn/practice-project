<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ArticleResource;
use App\Models\Article;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    /**
     * GET /api/articles
     * List the authenticated user's articles.
     */
    public function index(Request $request): JsonResponse
    {
        $articles = $request->user()
            ->articles()
            ->latest()
            ->get();

        return response()->json([
            'articles' => ArticleResource::collection($articles),
        ]);
    }

    /**
     * POST /api/articles
     * Submit a new article (status = pending).
     */
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'body'  => ['required', 'string', 'min:10'],
        ]);

        $article = $request->user()->articles()->create([
            'title'  => $data['title'],
            'body'   => $data['body'],
            'status' => Article::STATUS_PENDING,
        ]);

        return response()->json([
            'message' => 'Article submitted successfully. Pending admin approval.',
            'article' => new ArticleResource($article),
        ], 201);
    }

    /**
     * GET /api/articles/{article}
     * Show one article (must belong to logged-in user).
     */
    public function show(Request $request, Article $article): JsonResponse
    {
        if ($article->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        return response()->json([
            'article' => new ArticleResource($article),
        ]);
    }

    /**
     * PUT /api/articles/{article}
     * Update a pending article.
     */
    public function update(Request $request, Article $article): JsonResponse
    {
        if ($article->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        if (! $article->isPending()) {
            return response()->json(['message' => 'Only pending articles can be edited.'], 422);
        }

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'body'  => ['required', 'string', 'min:10'],
        ]);

        $article->update($data);

        return response()->json([
            'message' => 'Article updated successfully.',
            'article' => new ArticleResource($article),
        ]);
    }

    /**
     * DELETE /api/articles/{article}
     * Delete an article (must be own).
     */
    public function destroy(Request $request, Article $article): JsonResponse
    {
        if ($article->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        $article->delete();

        return response()->json(['message' => 'Article deleted successfully.']);
    }

    /**
     * GET /api/articles/approved
     * List all approved articles (public feed — no auth required).
     */
    public function approved(): JsonResponse
    {
        $articles = Article::with('user')
            ->where('status', Article::STATUS_APPROVED)
            ->latest()
            ->get();

        return response()->json([
            'articles' => ArticleResource::collection($articles),
        ]);
    }
}
