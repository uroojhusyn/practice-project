<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\ArticleResource;
use App\Models\Article;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    /**
     * GET /api/admin/articles?status=pending|approved|rejected
     * List all articles with optional status filter.
     */
    public function index(Request $request): JsonResponse
    {
        $status  = $request->query('status');
        $query   = Article::with('user')->latest();

        if (in_array($status, [Article::STATUS_PENDING, Article::STATUS_APPROVED, Article::STATUS_REJECTED])) {
            $query->where('status', $status);
        }

        $articles = $query->get();

        return response()->json([
            'counts' => [
                'all'      => Article::count(),
                'pending'  => Article::where('status', Article::STATUS_PENDING)->count(),
                'approved' => Article::where('status', Article::STATUS_APPROVED)->count(),
                'rejected' => Article::where('status', Article::STATUS_REJECTED)->count(),
            ],
            'articles' => ArticleResource::collection($articles),
        ]);
    }

    /**
     * GET /api/admin/articles/{article}
     * Show a single article.
     */
    public function show(Article $article): JsonResponse
    {
        $article->load('user');

        return response()->json([
            'article' => new ArticleResource($article),
        ]);
    }

    /**
     * POST /api/admin/articles/{article}/approve
     * Approve an article.
     */
    public function approve(Article $article): JsonResponse
    {
        $article->update([
            'status'     => Article::STATUS_APPROVED,
            'admin_note' => null,
        ]);

        return response()->json([
            'message' => 'Article approved.',
            'article' => new ArticleResource($article),
        ]);
    }

    /**
     * POST /api/admin/articles/{article}/reject
     * Reject an article with an optional note.
     */
    public function reject(Request $request, Article $article): JsonResponse
    {
        $data = $request->validate([
            'admin_note' => ['nullable', 'string', 'max:500'],
        ]);

        $article->update([
            'status'     => Article::STATUS_REJECTED,
            'admin_note' => $data['admin_note'] ?? null,
        ]);

        return response()->json([
            'message' => 'Article rejected.',
            'article' => new ArticleResource($article),
        ]);
    }
}
