<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Student') }} - View User</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; }
        body { min-height: 100vh; background: #f1f5f9; color: #0f172a; padding: 2rem 1rem; display: flex; flex-direction: column; align-items: center; }

        .page-header { width: 100%; max-width: 520px; display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; }
        .page-header h1 { font-size: 1.4rem; font-weight: 700; }

        .card { width: 100%; max-width: 520px; background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 2rem; box-shadow: 0 2px 8px rgba(0,0,0,0.05); }

        .alert { padding: 0.65rem 0.9rem; border-radius: 8px; font-size: 0.875rem; margin-bottom: 1rem; }
        .alert-success { background: #f0fdf4; color: #15803d; border: 1px solid #bbf7d0; }

        .avatar {
            width: 56px; height: 56px;
            border-radius: 50%;
            background: #2563eb;
            color: #fff;
            font-size: 1.4rem;
            font-weight: 700;
            display: flex; align-items: center; justify-content: center;
            margin-bottom: 1.25rem;
        }

        .detail-row { display: flex; justify-content: space-between; align-items: center; padding: 0.7rem 0; border-bottom: 1px solid #f1f5f9; font-size: 0.9rem; }
        .detail-row:last-of-type { border-bottom: none; }
        .detail-label { color: #64748b; font-weight: 500; }
        .detail-value { color: #0f172a; font-weight: 500; }

        .badge { display: inline-block; padding: 0.2rem 0.6rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 600; }
        .badge-admin { background: #fef3c7; color: #92400e; }
        .badge-user  { background: #dbeafe; color: #1e40af; }

        .btn { padding: 0.6rem 1.2rem; border: none; border-radius: 8px; font-size: 0.9rem; font-weight: 600; cursor: pointer; text-decoration: none; display: inline-block; transition: opacity 0.15s; }
        .btn:hover { opacity: 0.85; }
        .btn-warning   { background: #f59e0b; color: #fff; }
        .btn-danger    { background: #ef4444; color: #fff; }
        .btn-secondary { background: #f1f5f9; color: #0f172a; }

        .action-btns { display: flex; gap: 0.75rem; margin-top: 1.5rem; align-items: center; }
    </style>
</head>
<body>

    <div class="page-header">
        <h1>User Details</h1>
        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">← Back</a>
    </div>

    <div class="card">
        @if (session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif

        <div class="avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</div>

        <div class="detail-row">
            <span class="detail-label">ID</span>
            <span class="detail-value" style="color:#94a3b8;"># {{ $user->id }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Name</span>
            <span class="detail-value">{{ $user->name }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Email</span>
            <span class="detail-value">{{ $user->email }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Role</span>
            <span class="badge {{ $user->isAdmin() ? 'badge-admin' : 'badge-user' }}">
                {{ $user->typeLabel() }}
            </span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Joined</span>
            <span class="detail-value">{{ $user->created_at->format('d M Y, h:i A') }}</span>
        </div>

        <div class="action-btns">
            <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-warning">Edit</a>

            @if ($user->id !== auth()->id())
            <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                  onsubmit="return confirm('Delete {{ addslashes($user->name) }}? This cannot be undone.')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Delete</button>
            </form>
            @endif
        </div>
    </div>

</body>
</html>
