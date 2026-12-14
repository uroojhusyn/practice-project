<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }} - Review Article</title>
    <style>
        *{box-sizing:border-box;margin:0;padding:0;font-family:system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,sans-serif}
        body{min-height:100vh;background:#f1f5f9;color:#0f172a;padding:2rem 1rem;display:flex;flex-direction:column;align-items:center}
        .page-header{width:100%;max-width:720px;display:flex;justify-content:space-between;align-items:center;margin-bottom:1.5rem}
        .page-header h1{font-size:1.4rem;font-weight:700}
        .card{width:100%;max-width:720px;background:#fff;border:1px solid #e2e8f0;border-radius:12px;padding:2rem;box-shadow:0 2px 8px rgba(0,0,0,.05);margin-bottom:1rem}
        .alert{padding:.65rem .9rem;border-radius:8px;font-size:.875rem;margin-bottom:1rem}
        .alert-success{background:#f0fdf4;color:#15803d;border:1px solid #bbf7d0}
        .alert-error{background:#fef2f2;color:#b91c1c;border:1px solid #fecaca}
        .badge{display:inline-block;padding:.25rem .65rem;border-radius:9999px;font-size:.75rem;font-weight:600}
        .badge-pending{background:#fef3c7;color:#92400e}
        .badge-approved{background:#d1fae5;color:#065f46}
        .badge-rejected{background:#fee2e2;color:#991b1b}
        .article-title{font-size:1.5rem;font-weight:700;margin-bottom:.5rem}
        .article-meta{font-size:.85rem;color:#94a3b8;margin-bottom:1.5rem;display:flex;gap:1rem;align-items:center;flex-wrap:wrap}
        .article-body{font-size:.95rem;line-height:1.75;color:#334155;white-space:pre-wrap}
        .divider{border:none;border-top:1px solid #f1f5f9;margin:1.5rem 0}
        .section-title{font-size:.9rem;font-weight:600;margin-bottom:.75rem;color:#0f172a}
        .action-row{display:flex;gap:.75rem;align-items:flex-start;flex-wrap:wrap}
        label{display:block;font-size:.85rem;font-weight:500;margin-bottom:.35rem;color:#334155}
        textarea{width:100%;padding:.6rem .75rem;border:1px solid #cbd5e1;border-radius:8px;font-size:.9rem;outline:none;background:#fff;resize:vertical;min-height:80px;transition:border-color .15s}
        textarea:focus{border-color:#ef4444;box-shadow:0 0 0 3px rgba(239,68,68,.1)}
        .hint{font-size:.8rem;color:#94a3b8;margin-top:.25rem}
        .btn{padding:.55rem 1.1rem;border:none;border-radius:8px;font-size:.9rem;font-weight:600;cursor:pointer;text-decoration:none;display:inline-block;transition:opacity .15s}
        .btn:hover{opacity:.85}
        .btn-secondary{background:#f1f5f9;color:#0f172a}
        .btn-success{background:#059669;color:#fff}
        .btn-danger{background:#ef4444;color:#fff}
        .reject-form{flex:1;min-width:280px}
    </style>
</head>
<body>

    <div class="page-header">
        <h1>Review Article</h1>
        <a href="{{ route('admin.articles.index') }}" class="btn btn-secondary">← All Articles</a>
    </div>

    @if(session('status'))
        <div style="width:100%;max-width:720px;" class="alert alert-success">{{ session('status') }}</div>
    @endif
    @if($errors->any())
        <div style="width:100%;max-width:720px;" class="alert alert-error">{{ $errors->first() }}</div>
    @endif

    {{-- Article --}}
    <div class="card">
        <div class="article-title">{{ $article->title }}</div>
        <div class="article-meta">
            <span>By <strong>{{ $article->user->name }}</strong> ({{ $article->user->email }})</span>
            <span>{{ $article->created_at->format('d M Y, h:i A') }}</span>
            <span class="badge badge-{{ $article->status }}">{{ $article->statusLabel() }}</span>
        </div>
        <div class="article-body">{{ $article->body }}</div>

        @if($article->admin_note)
            <hr class="divider">
            <div style="font-size:.85rem;color:#64748b">
                <strong>Previous admin note:</strong> {{ $article->admin_note }}
            </div>
        @endif
    </div>

    {{-- Actions --}}
    @if(!$article->isApproved() || !$article->isRejected())
    <div class="card">
        <div class="section-title">Admin Action</div>
        <div class="action-row">

            {{-- Approve --}}
            @if(!$article->isApproved())
            <form method="POST" action="{{ route('admin.articles.approve', $article) }}">
                @csrf
                <button class="btn btn-success">✅ Approve Article</button>
            </form>
            @endif

            {{-- Reject with note --}}
            @if(!$article->isRejected())
            <form class="reject-form" method="POST" action="{{ route('admin.articles.reject', $article) }}">
                @csrf
                <div>
                    <label for="admin_note">Rejection Reason <span style="color:#94a3b8">(optional)</span></label>
                    <textarea id="admin_note" name="admin_note" placeholder="Explain why the article is rejected...">{{ old('admin_note', $article->admin_note) }}</textarea>
                    <div class="hint">This note will be shown to the user.</div>
                </div>
                <button class="btn btn-danger" style="margin-top:.75rem">❌ Reject Article</button>
            </form>
            @endif

        </div>
    </div>
    @endif

</body>
</html>
