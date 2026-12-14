<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }} - My Articles</title>
    <style>
        *{box-sizing:border-box;margin:0;padding:0;font-family:system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,sans-serif}
        body{min-height:100vh;background:#f1f5f9;color:#0f172a;padding:2rem 1rem}
        .wrap{max-width:860px;margin:0 auto}
        .page-header{display:flex;justify-content:space-between;align-items:center;margin-bottom:1.5rem}
        .page-header h1{font-size:1.5rem;font-weight:700}
        .card{background:#fff;border:1px solid #e2e8f0;border-radius:12px;padding:1.5rem;box-shadow:0 2px 8px rgba(0,0,0,.04);margin-bottom:1rem}
        .alert{padding:.65rem .9rem;border-radius:8px;font-size:.875rem;margin-bottom:1rem}
        .alert-success{background:#f0fdf4;color:#15803d;border:1px solid #bbf7d0}
        .badge{display:inline-block;padding:.2rem .6rem;border-radius:9999px;font-size:.72rem;font-weight:600}
        .badge-pending{background:#fef3c7;color:#92400e}
        .badge-approved{background:#d1fae5;color:#065f46}
        .badge-rejected{background:#fee2e2;color:#991b1b}
        .article-row{display:flex;justify-content:space-between;align-items:flex-start;gap:1rem;padding:.9rem 0;border-bottom:1px solid #f1f5f9}
        .article-row:last-child{border-bottom:none}
        .article-title{font-weight:600;font-size:.95rem;margin-bottom:.25rem}
        .article-meta{font-size:.8rem;color:#94a3b8}
        .article-note{font-size:.8rem;color:#b91c1c;margin-top:.35rem;background:#fef2f2;padding:.35rem .6rem;border-radius:6px}
        .btn{padding:.45rem .9rem;border:none;border-radius:7px;font-size:.85rem;font-weight:600;cursor:pointer;text-decoration:none;display:inline-block;transition:opacity .15s}
        .btn:hover{opacity:.85}
        .btn-primary{background:#2563eb;color:#fff}
        .btn-secondary{background:#f1f5f9;color:#0f172a}
        .btn-warning{background:#f59e0b;color:#fff}
        .btn-danger{background:#ef4444;color:#fff}
        .btn-sm{padding:.3rem .65rem;font-size:.78rem}
        .action-btns{display:flex;gap:.4rem;flex-shrink:0}
        .empty{text-align:center;padding:3rem 1rem;color:#94a3b8}
        .empty-icon{font-size:2.5rem;margin-bottom:.75rem}
    </style>
</head>
<body>
<div class="wrap">

    @if(session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    <div class="page-header">
        <h1>📄 My Articles</h1>
        <div style="display:flex;gap:.75rem">
            <a href="{{ route('user.dashboard') }}" class="btn btn-secondary">← Dashboard</a>
            <a href="{{ route('articles.create') }}" class="btn btn-primary">✏️ New Article</a>
        </div>
    </div>

    <div class="card">
        @if($articles->isEmpty())
            <div class="empty">
                <div class="empty-icon">📝</div>
                <p>You haven't submitted any articles yet.</p>
                <a href="{{ route('articles.create') }}" class="btn btn-primary" style="margin-top:1rem">Write your first article</a>
            </div>
        @else
            @foreach($articles as $article)
            <div class="article-row">
                <div>
                    <div class="article-title">{{ $article->title }}</div>
                    <div class="article-meta">
                        Submitted {{ $article->created_at->diffForHumans() }}
                        &nbsp;·&nbsp;
                        <span class="badge badge-{{ $article->status }}">{{ $article->statusLabel() }}</span>
                    </div>
                    @if($article->isRejected() && $article->admin_note)
                        <div class="article-note">🔴 Admin note: {{ $article->admin_note }}</div>
                    @endif
                </div>
                <div class="action-btns">
                    <a href="{{ route('articles.show', $article) }}" class="btn btn-secondary btn-sm">View</a>
                    @if($article->isPending())
                        <a href="{{ route('articles.edit', $article) }}" class="btn btn-warning btn-sm">Edit</a>
                    @endif
                    <form method="POST" action="{{ route('articles.destroy', $article) }}"
                          onsubmit="return confirm('Delete this article?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm">Delete</button>
                    </form>
                </div>
            </div>
            @endforeach
        @endif
    </div>

</div>
</body>
</html>
