<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }} - Articles</title>
    <style>
        *{box-sizing:border-box;margin:0;padding:0;font-family:system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,sans-serif}
        body{min-height:100vh;background:#f1f5f9;color:#0f172a;padding:2rem 1rem}
        .wrap{max-width:960px;margin:0 auto}
        .page-header{display:flex;justify-content:space-between;align-items:center;margin-bottom:1.5rem}
        .page-header h1{font-size:1.5rem;font-weight:700}
        .card{background:#fff;border:1px solid #e2e8f0;border-radius:12px;padding:1.5rem;box-shadow:0 2px 8px rgba(0,0,0,.04);margin-bottom:1rem}
        .alert{padding:.65rem .9rem;border-radius:8px;font-size:.875rem;margin-bottom:1rem}
        .alert-success{background:#f0fdf4;color:#15803d;border:1px solid #bbf7d0}

        /* Stats */
        .stats{display:grid;grid-template-columns:repeat(4,1fr);gap:.75rem;margin-bottom:1.5rem}
        .stat-box{background:#fff;border:1px solid #e2e8f0;border-radius:10px;padding:1rem;text-align:center}
        .stat-num{font-size:1.6rem;font-weight:700}
        .stat-label{font-size:.78rem;color:#94a3b8;margin-top:.2rem}
        .stat-all    .stat-num{color:#0f172a}
        .stat-pending .stat-num{color:#d97706}
        .stat-approved .stat-num{color:#059669}
        .stat-rejected .stat-num{color:#dc2626}

        /* Filter tabs */
        .tabs{display:flex;gap:.5rem;margin-bottom:1.25rem;flex-wrap:wrap}
        .tab{padding:.4rem .9rem;border-radius:7px;font-size:.85rem;font-weight:600;text-decoration:none;border:1px solid #e2e8f0;color:#64748b;background:#fff;transition:all .15s}
        .tab:hover{border-color:#94a3b8}
        .tab.active-all{background:#0f172a;color:#fff;border-color:#0f172a}
        .tab.active-pending{background:#d97706;color:#fff;border-color:#d97706}
        .tab.active-approved{background:#059669;color:#fff;border-color:#059669}
        .tab.active-rejected{background:#dc2626;color:#fff;border-color:#dc2626}

        /* Badge */
        .badge{display:inline-block;padding:.2rem .6rem;border-radius:9999px;font-size:.72rem;font-weight:600}
        .badge-pending{background:#fef3c7;color:#92400e}
        .badge-approved{background:#d1fae5;color:#065f46}
        .badge-rejected{background:#fee2e2;color:#991b1b}

        /* Table */
        table{width:100%;border-collapse:collapse;font-size:.875rem}
        thead tr{background:#f8fafc;border-bottom:2px solid #e2e8f0}
        th{padding:.65rem .75rem;text-align:left;font-weight:600;color:#64748b;font-size:.78rem;text-transform:uppercase;letter-spacing:.04em}
        td{padding:.65rem .75rem;border-bottom:1px solid #f1f5f9;color:#334155;vertical-align:middle}
        tbody tr:last-child td{border-bottom:none}
        tbody tr:hover{background:#f8fafc}

        .btn{padding:.4rem .85rem;border:none;border-radius:7px;font-size:.82rem;font-weight:600;cursor:pointer;text-decoration:none;display:inline-block;transition:opacity .15s}
        .btn:hover{opacity:.85}
        .btn-secondary{background:#f1f5f9;color:#0f172a}
        .btn-success{background:#059669;color:#fff}
        .btn-danger{background:#ef4444;color:#fff}

        .action-btns{display:flex;gap:.4rem;align-items:center}
        .empty{text-align:center;padding:3rem;color:#94a3b8}
    </style>
</head>
<body>
<div class="wrap">

    @if(session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    <div class="page-header">
        <h1>📄 Manage Articles</h1>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">← Dashboard</a>
    </div>

    {{-- Stats --}}
    <div class="stats">
        <div class="stat-box stat-all">
            <div class="stat-num">{{ $counts['all'] }}</div>
            <div class="stat-label">Total</div>
        </div>
        <div class="stat-box stat-pending">
            <div class="stat-num">{{ $counts['pending'] }}</div>
            <div class="stat-label">Pending</div>
        </div>
        <div class="stat-box stat-approved">
            <div class="stat-num">{{ $counts['approved'] }}</div>
            <div class="stat-label">Approved</div>
        </div>
        <div class="stat-box stat-rejected">
            <div class="stat-num">{{ $counts['rejected'] }}</div>
            <div class="stat-label">Rejected</div>
        </div>
    </div>

    {{-- Filter Tabs --}}
    <div class="tabs">
        <a href="{{ route('admin.articles.index') }}"
           class="tab {{ $filter === 'all' ? 'active-all' : '' }}">All ({{ $counts['all'] }})</a>
        <a href="{{ route('admin.articles.index', ['status' => 'pending']) }}"
           class="tab {{ $filter === 'pending' ? 'active-pending' : '' }}">⏳ Pending ({{ $counts['pending'] }})</a>
        <a href="{{ route('admin.articles.index', ['status' => 'approved']) }}"
           class="tab {{ $filter === 'approved' ? 'active-approved' : '' }}">✅ Approved ({{ $counts['approved'] }})</a>
        <a href="{{ route('admin.articles.index', ['status' => 'rejected']) }}"
           class="tab {{ $filter === 'rejected' ? 'active-rejected' : '' }}">❌ Rejected ({{ $counts['rejected'] }})</a>
    </div>

    <div class="card">
        @if($articles->isEmpty())
            <div class="empty">No articles found.</div>
        @else
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Title</th>
                    <th>Author</th>
                    <th>Status</th>
                    <th>Submitted</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($articles as $a)
                <tr>
                    <td style="color:#94a3b8">{{ $a->id }}</td>
                    <td><strong>{{ Str::limit($a->title, 50) }}</strong></td>
                    <td>{{ $a->user->name }}</td>
                    <td><span class="badge badge-{{ $a->status }}">{{ $a->statusLabel() }}</span></td>
                    <td style="color:#94a3b8;font-size:.8rem">{{ $a->created_at->diffForHumans() }}</td>
                    <td>
                        <div class="action-btns">
                            <a href="{{ route('admin.articles.show', $a) }}" class="btn btn-secondary">View</a>
                            @if(!$a->isApproved())
                            <form method="POST" action="{{ route('admin.articles.approve', $a) }}">
                                @csrf
                                <button class="btn btn-success">Approve</button>
                            </form>
                            @endif
                            @if(!$a->isRejected())
                            <form method="POST" action="{{ route('admin.articles.reject', $a) }}"
                                  onsubmit="return confirm('Reject this article?')">
                                @csrf
                                <button class="btn btn-danger">Reject</button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif
    </div>

</div>
</body>
</html>
