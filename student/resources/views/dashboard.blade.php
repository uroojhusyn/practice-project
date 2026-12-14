<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Student') }} - {{ $title }}</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; }
        body { min-height: 100vh; background: #f1f5f9; color: #0f172a; padding: 2rem 1rem; }

        .page-header {
            max-width: 900px;
            margin: 0 auto 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
        }
        .page-header h1 { font-size: 1.5rem; font-weight: 700; }

        .header-right { display: flex; align-items: center; gap: 0.75rem; }

        .card {
            max-width: 900px;
            margin: 0 auto 1.5rem;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        }

        .info-grid { display: flex; gap: 1rem; flex-wrap: wrap; }
        .info-item { font-size: 0.9rem; color: #334155; }
        .info-item strong { color: #0f172a; }

        /* Badge */
        .badge {
            display: inline-block;
            padding: 0.2rem 0.6rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        .badge-admin { background: #fef3c7; color: #92400e; }
        .badge-user  { background: #dbeafe; color: #1e40af; }

        /* Alerts */
        .alert { padding: 0.65rem 0.9rem; border-radius: 8px; font-size: 0.875rem; margin-bottom: 1rem; }
        .alert-success { background: #f0fdf4; color: #15803d; border: 1px solid #bbf7d0; }
        .alert-error   { background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca; }

        /* Table */
        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }
        .table-header h2 { font-size: 1.1rem; font-weight: 600; }

        table { width: 100%; border-collapse: collapse; font-size: 0.875rem; }
        thead tr { background: #f8fafc; border-bottom: 2px solid #e2e8f0; }
        th { padding: 0.65rem 0.75rem; text-align: left; font-weight: 600; color: #64748b; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.04em; }
        td { padding: 0.65rem 0.75rem; border-bottom: 1px solid #f1f5f9; color: #334155; vertical-align: middle; }
        tbody tr:last-child td { border-bottom: none; }
        tbody tr:hover { background: #f8fafc; }

        /* Buttons */
        .btn {
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 7px;
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: opacity 0.15s;
        }
        .btn:hover { opacity: 0.85; }
        .btn-primary   { background: #2563eb; color: #fff; }
        .btn-secondary { background: #f1f5f9; color: #0f172a; }
        .btn-warning   { background: #f59e0b; color: #fff; }
        .btn-danger    { background: #ef4444; color: #fff; }
        .btn-dark      { background: #0f172a; color: #fff; }
        .btn-sm        { padding: 0.35rem 0.7rem; font-size: 0.8rem; }

        .action-btns { display: flex; gap: 0.4rem; align-items: center; }

        /* Bottom nav */
        .bottom-nav {
            max-width: 900px;
            margin: 0 auto;
            display: flex;
            gap: 0.75rem;
            align-items: center;
        }
    </style>
</head>
<body>

    {{-- Alerts --}}
    <div style="max-width:900px; margin:0 auto;">
        @if (session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-error">{{ $errors->first() }}</div>
        @endif
    </div>

    {{-- Page Header --}}
    <div class="page-header">
        <h1>{{ $title }}</h1>
        <div class="header-right">
            <span class="badge {{ auth()->user()->isAdmin() ? 'badge-admin' : 'badge-user' }}">
                {{ auth()->user()->typeLabel() }}
            </span>
            <span style="font-size:0.875rem; color:#64748b;">{{ auth()->user()->name }}</span>
        </div>
    </div>

    {{-- Info Card --}}
    <div class="card">
        <div class="info-grid">
            <div class="info-item"><strong>Name:</strong> {{ auth()->user()->name }}</div>
            <div class="info-item"><strong>Email:</strong> {{ auth()->user()->email }}</div>
            <div class="info-item"><strong>Role:</strong> {{ auth()->user()->typeLabel() }}</div>
        </div>
    </div>

    {{-- Users Table (Admin only) --}}
    @if (isset($users))
    <div class="card">
        <div class="table-header">
            <h2>All Users ({{ $users->count() }})</h2>
            <a href="{{ route('admin.users.create') }}" class="btn btn-primary">+ Add User</a>
        </div>

        @if ($users->isEmpty())
            <p style="color:#64748b; font-size:0.9rem;">No users found.</p>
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
                    <td style="color:#94a3b8;">{{ $u->id }}</td>
                    <td><strong>{{ $u->name }}</strong></td>
                    <td>{{ $u->email }}</td>
                    <td>
                        <span class="badge {{ $u->isAdmin() ? 'badge-admin' : 'badge-user' }}">
                            {{ $u->typeLabel() }}
                        </span>
                    </td>
                    <td>
                        <div class="action-btns">
                            <a href="{{ route('admin.users.show', $u) }}" class="btn btn-secondary btn-sm">View</a>
                            <a href="{{ route('admin.users.edit', $u) }}" class="btn btn-warning btn-sm">Edit</a>
                            @if ($u->id !== auth()->id())
                            <form method="POST" action="{{ route('admin.users.destroy', $u) }}"
                                  onsubmit="return confirm('Delete {{ $u->name }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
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
    @endif

    {{-- Quick Links --}}
    @if (auth()->user()->isAdmin())
    <div class="card" style="max-width:900px; margin:0 auto 1.5rem;">
        <div style="font-size:0.85rem; font-weight:600; color:#64748b; margin-bottom:0.75rem; text-transform:uppercase; letter-spacing:0.04em;">Quick Links</div>
        <div style="display:flex; gap:0.75rem; flex-wrap:wrap;">
            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">👥 Manage Users</a>
            <a href="{{ route('admin.articles.index') }}" class="btn btn-secondary">📄 Manage Articles</a>
            <a href="{{ route('admin.articles.index', ['status' => 'pending']) }}" class="btn btn-primary">⏳ Pending Articles</a>
        </div>
    </div>
    @else
    <div class="card" style="max-width:900px; margin:0 auto 1.5rem;">
        <div style="font-size:0.85rem; font-weight:600; color:#64748b; margin-bottom:0.75rem; text-transform:uppercase; letter-spacing:0.04em;">Quick Links</div>
        <div style="display:flex; gap:0.75rem; flex-wrap:wrap;">
            <a href="{{ route('articles.index') }}" class="btn btn-secondary">📄 My Articles</a>
            <a href="{{ route('articles.create') }}" class="btn btn-primary">✏️ Write Article</a>
        </div>
    </div>
    @endif

    {{-- Bottom Nav --}}
    <div class="bottom-nav">
        <a href="{{ route('home') }}" class="btn btn-secondary">Home</a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-dark">Logout</button>
        </form>
    </div>

</body>
</html>
