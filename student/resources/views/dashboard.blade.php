<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Student') }} - {{ $title }}</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        }
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #f8fafc;
            color: #0f172a;
            padding: 1.5rem;
        }
        .card {
            width: 100%;
            max-width: 680px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 2rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.25rem;
        }
        .badge {
            display: inline-block;
            padding: 0.25rem 0.65rem;
            border-radius: 9999px;
            font-size: 0.78rem;
            font-weight: 600;
        }
        .badge-admin {
            background: #fef3c7;
            color: #92400e;
        }
        .badge-user {
            background: #dbeafe;
            color: #1e40af;
        }
        .info {
            margin-bottom: 1.5rem;
            color: #334155;
            font-size: 0.95rem;
            line-height: 1.6;
        }
        .actions {
            display: flex;
            gap: 0.75rem;
            align-items: center;
        }
        .btn {
            padding: 0.6rem 1.1rem;
            border: none;
            border-radius: 8px;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        .btn-primary {
            background: #0f172a;
            color: #ffffff;
        }
        .btn-secondary {
            background: #f1f5f9;
            color: #0f172a;
        }
        .alert {
            padding: 0.65rem 0.75rem;
            border-radius: 8px;
            font-size: 0.85rem;
            margin-bottom: 1rem;
        }
        .alert-error {
            background: #fef2f2;
            color: #b91c1c;
            border: 1px solid #fecaca;
        }
        .alert-success {
            background: #f0fdf4;
            color: #15803d;
            border: 1px solid #bbf7d0;
        }
        .users-list {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
            margin-top: 1.5rem;
            margin-bottom: 1.5rem;
        }
        .user-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.55rem 0.75rem;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            font-size: 0.875rem;
        }
    </style>
</head>
<body>
    <div class="card">
        @if (session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-error">{{ $errors->first() }}</div>
        @endif

        <div class="header">
            <h1>{{ $title }}</h1>
            <span class="badge {{ auth()->user()->isAdmin() ? 'badge-admin' : 'badge-user' }}">
                {{ auth()->user()->typeLabel() }} (Type {{ auth()->user()->user_type }})
            </span>
        </div>

        <div class="info">
            <p>Welcome, <strong>{{ auth()->user()->name }}</strong> ({{ auth()->user()->email }}).</p>
            @if (auth()->user()->isAdmin())
                <p>You are logged in with <strong>Admin (1)</strong> access.</p>
            @else
                <p>You are logged in with <strong>User (2)</strong> access.</p>
            @endif
        </div>

        @if (isset($users))
            <h3>All Users ({{ $users->count() }})</h3>
            <ul class="users-list">
                @foreach ($users as $u)
                    <li class="user-item">
                        <span><strong>{{ $u->name }}</strong> — {{ $u->email }}</span>
                        <span class="badge {{ $u->isAdmin() ? 'badge-admin' : 'badge-user' }}">
                            {{ $u->typeLabel() }} ({{ $u->user_type }})
                        </span>
                    </li>
                @endforeach
            </ul>
        @endif

        <div class="actions">
            <a href="{{ route('home') }}" class="btn btn-secondary">Home</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-primary">Logout</button>
            </form>
        </div>
    </div>
</body>
</html>
