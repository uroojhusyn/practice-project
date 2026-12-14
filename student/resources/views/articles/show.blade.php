<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }} - {{ $article->title }}</title>
    <style>
        *{box-sizing:border-box;margin:0;padding:0;font-family:system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,sans-serif}
        body{min-height:100vh;background:#f1f5f9;color:#0f172a;padding:2rem 1rem;display:flex;flex-direction:column;align-items:center}
        .page-header{width:100%;max-width:680px;display:flex;justify-content:space-between;align-items:center;margin-bottom:1.5rem}
        .page-header h1{font-size:1.4rem;font-weight:700}
        .card{width:100%;max-width:680px;background:#fff;border:1px solid #e2e8f0;border-radius:12px;padding:2rem;box-shadow:0 2px 8px rgba(0,0,0,.05);margin-bottom:1rem}
        .badge{display:inline-block;padding:.25rem .65rem;border-radius:9999px;font-size:.75rem;font-weight:600}
        .badge-pending{background:#fef3c7;color:#92400e}
        .badge-approved{background:#d1fae5;color:#065f46}
        .badge-rejected{background:#fee2e2;color:#991b1b}
        .article-title{font-size:1.4rem;font-weight:700;margin-bottom:.5rem}
        .article-meta{font-size:.85rem;color:#94a3b8;margin-bottom:1.5rem;display:flex;gap:1rem;align-items:center;flex-wrap:wrap}
        .article-body{font-size:.95rem;line-height:1.75;color:#334155;white-space:pre-wrap}
        .admin-note{background:#fef2f2;border:1px solid #fecaca;border-radius:8px;padding:.75rem 1rem;margin-top:1.25rem;font-size:.875rem;color:#b91c1c}
        .btn{padding:.5rem 1rem;border:none;border-radius:8px;font-size:.875rem;font-weight:600;cursor:pointer;text-decoration:none;display:inline-block;transition:opacity .15s}
        .btn:hover{opacity:.85}
        .btn-secondary{background:#f1f5f9;color:#0f172a}
        .btn-warning{background:#f59e0b;color:#fff}
        .action-btns{display:flex;gap:.6rem;flex-wrap:wrap}
    </style>
</head>
<body>

    <div class="page-header">
        <h1>Article Detail</h1>
        <a href="{{ route('articles.index') }}" class="btn btn-secondary">← My Articles</a>
    </div>

    <div class="card">
        <div class="article-title">{{ $article->title }}</div>
        <div class="article-meta">
            <span>Submitted {{ $article->created_at->format('d M Y, h:i A') }}</span>
            <span class="badge badge-{{ $article->status }}">{{ $article->statusLabel() }}</span>
        </div>
        <div class="article-body">{{ $article->body }}</div>

        @if($article->isRejected() && $article->admin_note)
            <div class="admin-note">
                <strong>🔴 Admin Note:</strong> {{ $article->admin_note }}
            </div>
        @endif
    </div>

    <div class="action-btns">
        @if($article->isPending())
            <a href="{{ route('articles.edit', $article) }}" class="btn btn-warning">Edit Article</a>
        @endif
    </div>

</body>
</html>
