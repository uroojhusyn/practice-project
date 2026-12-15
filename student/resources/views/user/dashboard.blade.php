<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Student') }} — My Dashboard</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; }
        body { min-height: 100vh; background: #f1f5f9; color: #0f172a; padding: 2rem 1rem; }

        .wrap { max-width: 760px; margin: 0 auto; }

        /* ── Top bar ── */
        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }
        .topbar-left h1 { font-size: 1.5rem; font-weight: 700; }
        .topbar-left p  { font-size: 0.85rem; color: #64748b; margin-top: 0.2rem; }
        .topbar-right   { display: flex; align-items: center; gap: 0.75rem; }

        /* ── Badge ── */
        .badge {
            display: inline-block;
            padding: 0.25rem 0.65rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 700;
        }
        .badge-user     { background: #dbeafe; color: #1e40af; }
        .badge-pending  { background: #fef3c7; color: #92400e; }
        .badge-approved { background: #d1fae5; color: #065f46; }
        .badge-rejected { background: #fee2e2; color: #991b1b; }

        /* ── Alerts ── */
        .alert { padding: 0.65rem 0.9rem; border-radius: 8px; font-size: 0.875rem; margin-bottom: 1.25rem; }
        .alert-success { background: #f0fdf4; color: #15803d; border: 1px solid #bbf7d0; }
        .alert-error   { background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca; }

        /* ── Stat cards ── */
        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 0.75rem;
            margin-bottom: 1.5rem;
        }
        @media (max-width: 520px) { .stats { grid-template-columns: 1fr 1fr; } }
        .stat-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 1.1rem 1rem;
            text-align: center;
        }
        .stat-num   { font-size: 1.75rem; font-weight: 700; }
        .stat-label { font-size: 0.78rem; color: #94a3b8; margin-top: 0.2rem; }
        .stat-total    .stat-num { color: #2563eb; }
        .stat-pending  .stat-num { color: #d97706; }
        .stat-approved .stat-num { color: #059669; }

        /* ── Card ── */
        .card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
            margin-bottom: 1.5rem;
        }
        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }
        .card-header h2 { font-size: 1rem; font-weight: 600; }

        /* ── Article rows ── */
        .article-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 1rem;
            padding: 0.85rem 0;
            border-bottom: 1px solid #f1f5f9;
        }
        .article-row:last-child { border-bottom: none; }
        .article-title { font-weight: 600; font-size: 0.9rem; margin-bottom: 0.2rem; }
        .article-meta  { font-size: 0.78rem; color: #94a3b8; }
        .article-note  { font-size: 0.78rem; color: #b91c1c; margin-top: 0.3rem; background: #fef2f2; padding: 0.3rem 0.6rem; border-radius: 5px; }

        /* ── Buttons ── */
        .btn {
            padding: 0.45rem 0.9rem;
            border: none;
            border-radius: 7px;
            font-size: 0.82rem;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: opacity 0.15s;
        }
        .btn:hover     { opacity: 0.85; }
        .btn-primary   { background: #2563eb; color: #fff; }
        .btn-secondary { background: #f1f5f9; color: #0f172a; }
        .btn-warning   { background: #f59e0b; color: #fff; }
        .btn-danger    { background: #ef4444; color: #fff; }
        .btn-dark      { background: #0f172a; color: #fff; }
        .btn-sm        { padding: 0.3rem 0.65rem; font-size: 0.78rem; }
        .action-btns   { display: flex; gap: 0.4rem; align-items: center; flex-shrink: 0; }

        /* ── Empty state ── */
        .empty { text-align: center; padding: 2.5rem 1rem; color: #94a3b8; }
        .empty-icon { font-size: 2.5rem; margin-bottom: 0.5rem; }

        /* ── Bottom nav ── */
        .bottom-nav { display: flex; gap: 0.75rem; align-items: center; padding-top: 0.5rem; }
    </style>
</head>
<body>
<div class="wrap">

    {{-- Alerts --}}
    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-error">{{ $errors->first() }}</div>
    @endif

    {{-- Top Bar --}}
    <div class="topbar">
        <div class="topbar-left">
            <h1>👤 My Dashboard</h1>
            <p>Welcome, <strong>{{ auth()->user()->name }}</strong> &nbsp;·&nbsp; {{ auth()->user()->email }}</p>
        </div>
        <div class="topbar-right">
            <span class="badge badge-user">User</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-dark">Logout</button>
            </form>
        </div>
    </div>

    {{-- Stats --}}
    <div class="stats">
        <div class="stat-card stat-total">
            <div class="stat-num">{{ $articles->count() }}</div>
            <div class="stat-label">Total Articles</div>
        </div>
        <div class="stat-card stat-pending">
            <div class="stat-num">{{ $articles->where('status', 'pending')->count() }}</div>
            <div class="stat-label">Pending</div>
        </div>
        <div class="stat-card stat-approved">
            <div class="stat-num">{{ $articles->where('status', 'approved')->count() }}</div>
            <div class="stat-label">Approved</div>
        </div>
    </div>

    {{-- Quick Actions --}}
    <div class="card">
        <div class="card-header"><h2>Quick Actions</h2></div>
        <div style="display:flex; gap:0.75rem; flex-wrap:wrap;">
            <a href="{{ route('articles.create') }}" class="btn btn-primary">✏️ Write Article</a>
            <a href="{{ route('articles.index') }}"  class="btn btn-secondary">📄 All My Articles</a>
        </div>
    </div>

    {{-- Recent Articles --}}
    <div class="card">
        <div class="card-header">
            <h2>My Articles ({{ $articles->count() }})</h2>
            <a href="{{ route('articles.create') }}" class="btn btn-primary btn-sm">+ New</a>
        </div>

        @if ($articles->isEmpty())
            <div class="empty">
                <div class="empty-icon">📝</div>
                <p>No articles yet. Write your first one!</p>
                <a href="{{ route('articles.create') }}" class="btn btn-primary" style="margin-top:1rem;">Write Article</a>
            </div>
        @else
            @foreach ($articles as $article)
            <div class="article-row">
                <div>
                    <div class="article-title">{{ $article->title }}</div>
                    <div class="article-meta">
                        {{ $article->created_at->diffForHumans() }}
                        &nbsp;·&nbsp;
                        <span class="badge badge-{{ $article->status }}">{{ $article->statusLabel() }}</span>
                    </div>
                    @if ($article->isRejected() && $article->admin_note)
                        <div class="article-note">🔴 {{ $article->admin_note }}</div>
                    @endif
                </div>
                <div class="action-btns">
                    <a href="{{ route('articles.show', $article) }}" class="btn btn-secondary btn-sm">View</a>
                    @if ($article->isPending())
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

    {{-- Bottom Nav --}}
    <div class="bottom-nav">
        <a href="{{ route('home') }}" class="btn btn-secondary">🏠 Home</a>
    </div>

</div>
</body>
</html>
