<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Student') }}</title>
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
            background: #f8fafc;
            color: #0f172a;
        }

        .container {
            text-align: center;
            padding: 2rem;
        }

        .icon {
            font-size: 3rem;
            margin-bottom: 1rem;
        }

        h1 {
            font-size: 2rem;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 0.5rem;
        }

        p {
            font-size: 1rem;
            color: #64748b;
            margin-bottom: 2rem;
        }

        .buttons {
            display: flex;
            gap: 0.75rem;
            justify-content: center;
        }

        a.btn {
            padding: 0.65rem 1.5rem;
            border-radius: 8px;
            font-size: 0.95rem;
            font-weight: 600;
            text-decoration: none;
            transition: background 0.15s ease;
        }

        .btn-primary {
            background: #2563eb;
            color: #ffffff;
        }

        .btn-primary:hover {
            background: #1d4ed8;
        }

        .btn-outline {
            background: #ffffff;
            color: #2563eb;
            border: 1px solid #2563eb;
        }

        .btn-outline:hover {
            background: #eff6ff;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="icon">🎓</div>
        <h1>{{ config('app.name', 'Student') }}</h1>
        <p>Manage your student records with ease.</p>

        @auth
            <div class="buttons">
                <a href="{{ route(auth()->user()->isAdmin() ? 'admin.dashboard' : 'user.dashboard') }}" class="btn btn-primary">
                    Go to Dashboard
                </a>
            </div>
        @else
            <div class="buttons">
                <a href="{{ route('home') }}#login" class="btn btn-primary" onclick="openLogin()">Login</a>
                <a href="{{ route('home') }}#signup" class="btn btn-outline" onclick="openSignup()">Sign Up</a>
            </div>
        @endauth
    </div>
</body>
</html>
