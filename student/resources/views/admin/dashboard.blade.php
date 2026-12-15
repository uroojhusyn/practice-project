<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Student') }} — Admin Dashboard</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; }
        body { min-height: 100vh; background: #f1f5f9; color: #0f172a; padding: 2rem 1rem; }

        /* ── Layout ── */
        .wrap { max-width: 960px; margin: 0 auto; }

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
        .badge-admin    { background: #fef3c7; color: #92400e; }
        .badge-pending  { background: #fef3c7; color: #92400e; }
        .badge-approved { background: #d1fae5; color: #065f46; }
        .badge-rejected { background: #fee2e2; color: #991b1b; }
        .badge-user     { background: #dbeafe; color: #1e40af; }

        /* ── Alerts ── */
        .alert { padding: 0.65rem 0.9rem; border-radius: 8px; font-size: 0.875rem; margin-bottom: 1.25rem; }
        .alert-success { background: #f0fdf4; color: #15803d; border: 1px solid #bbf7d0; }
        .alert-error   { background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca; }

        /* ── Stat cards ── */
        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 0.75rem;
            margin-bottom: 1.5rem;
        }
        @media (max-width: 640px) { .stats { grid-template-columns: repeat(2, 1fr); } }
        .stat-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 1.1rem 1rem;
            text-align: center;
        }
        .stat-num   { font-size: 1.75rem; font-weight: 700; }
        .stat-label { font-size: 0.78rem; color: #94a3b8; margin-top: 0.2rem; }
        .stat-users    .stat-num { color: #2563eb; }
        .stat-pending  .stat-num { color: #d97706; }
        .stat-approved .stat-num { color: #059669; }
        .stat-rejected .stat-num { color: #dc2626; }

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

        /* ── Table ── */
        table { width: 100%; border-collapse: collapse; font-size: 0.875rem; }
        thead tr { background: #f8fafc; border-bottom: 2px solid #e2e8f0; }
        th { padding: 0.6rem 0.75rem; text-align: left; font-weight: 600; color: #64748b; font-size: 0.78rem; text-transform: uppercase; letter-spacing: 0.04em; }
        td { padding: 0.65rem 0.75rem; border-bottom: 1px solid #f1f5f9; color: #334155; vertical-align: middle; }
        tbody tr:last-child td { border-bottom: none; }
        tbody tr:hover { background: #f8fafc; }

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
        .btn:hover      { opacity: 0.85; }
        .btn-primary    { background: #2563eb; color: #fff; }
        .btn-secondary  { background: #f1f5f9; color: #0f172a; }
        .btn-warning    { background: #f59e0b; color: #fff; }
        .btn-danger     { background: #ef4444; color: #fff; }
        .btn-success    { background: #059669; color: #fff; }
        .btn-dark       { background: #0f172a; color: #fff; }
        .btn-sm         { padding: 0.3rem 0.65rem; font-size: 0.78rem; }
        .action-btns    { display: flex; gap: 0.4rem; align-items: center; }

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
            <h1>🛡️ Admin Dashboard</h1>
            <p>Welcome back, <strong>{{ auth()->user()->name }}</strong></p>
        </div>
        <div class="topbar-right">
            <span class="badge badge-admin">Admin</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-dark">Logout</button>
            </form>
        </div>
    </div>

    {{-- Stats --}}
    <div class="stats">
        <div class="stat-card stat-users">
            <div class="stat-num">{{ $users->count() }}</div>
            <div class="stat-label">Total Users</div>
        </div>
        <div class="stat-card stat-pending">
            <div class="stat-num">{{ $articleStats['pending'] }}</div>
            <div class="stat-label">Pending Articles</div>
        </div>
        <div class="stat-card stat-approved">
            <div class="stat-num">{{ $articleStats['approved'] }}</div>
            <div class="stat-label">Approved Articles</div>
        </div>
        <div class="stat-card stat-rejected">
            <div class="stat-num">{{ $articleStats['rejected'] }}</div>
            <div class="stat-label">Rejected Articles</div>
        </div>
    </div>

    {{-- Quick Actions --}}
    <div class="card">
        <div class="card-header">
            <h2>Quick Actions</h2>
        </div>
        <div style="display:flex; gap:0.75rem; flex-wrap:wrap;">
            <a href="{{ route('admin.users.index') }}"                              class="btn btn-secondary">👥 Manage Users</a>
            <a href="{{ route('admin.users.create') }}"                             class="btn btn-primary">+ Add User</a>
            <a href="{{ route('admin.articles.index') }}"                           class="btn btn-secondary">📄 All Articles</a>
            <a href="{{ route('admin.articles.index', ['status'=>'pending']) }}"    class="btn btn-warning">⏳ Pending ({{ $articleStats['pending'] }})</a>
        </div>
    </div>

    {{-- Users Table --}}
    <div class="card">
        <div class="card-header">
            <h2>All Users ({{ $users->count() }})</h2>
            <a href="{{ route('admin.users.create') }}" class="btn btn-primary btn-sm">+ Add User</a>
        </div>

        @if ($users->isEmpty())
            <p style="color:#94a3b8; font-size:0.9rem;">No users yet.</p>
        @else
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $u)
                <tr>
                    <td style="color:#94a3b8">{{ $u->id }}</td>
                    <td><strong>{{ $u->name }}</strong></td>
                    <td>{{ $u->email }}</td>
                    <td>
                        <span class="badge {{ $u->isAdmin() ? 'badge-admin' : 'badge-user' }}">
                            {{ $u->typeLabel() }}
                        </span>
                    </td>
                    <td>
                        <div class="action-btns">
                            <a href="{{ route('admin.users.show', $u) }}"  class="btn btn-secondary btn-sm">View</a>
                            <a href="{{ route('admin.users.edit',  $u) }}"  class="btn btn-warning btn-sm">Edit</a>
                            @if ($u->id !== auth()->id())
                            <form method="POST" action="{{ route('admin.users.destroy', $u) }}"
                                  onsubmit="return confirm('Delete {{ addslashes($u->name) }}?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-sm">Delete</button>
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

    {{-- Bottom Nav --}}
    <div class="bottom-nav">
        <a href="{{ route('home') }}" class="btn btn-secondary">🏠 Home</a>
    </div>

</div>
</body>
</html>
