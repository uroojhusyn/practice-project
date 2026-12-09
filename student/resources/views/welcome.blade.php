<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Student') }} - Login & Sign Up</title>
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
        .container {
            width: 100%;
            max-width: 900px;
            display: grid;
            grid-template-columns: 380px 1fr;
            gap: 1.5rem;
            align-items: start;
        }
        @media (max-width: 768px) {
            .container {
                grid-template-columns: 1fr;
                max-width: 420px;
            }
        }
        .card {
            width: 100%;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 2rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        }
        .users-title {
            font-size: 1.05rem;
            font-weight: 600;
            margin-bottom: 1rem;
            color: #0f172a;
        }
        .users-list {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 0.6rem;
        }
        .user-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.6rem 0.75rem;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            font-size: 0.875rem;
        }
        .user-name {
            font-weight: 600;
            color: #0f172a;
        }
        .user-email {
            color: #64748b;
            font-size: 0.8rem;
        }
        .empty-text {
            color: #64748b;
            font-size: 0.875rem;
        }
        .tabs {
            display: flex;
            gap: 0.5rem;
            margin-bottom: 1.5rem;
            background: #f1f5f9;
            padding: 0.25rem;
            border-radius: 8px;
        }
        .tab-btn {
            flex: 1;
            padding: 0.55rem 1rem;
            border: none;
            background: transparent;
            border-radius: 6px;
            font-size: 0.9rem;
            font-weight: 600;
            color: #64748b;
            cursor: pointer;
            transition: all 0.15s ease;
        }
        .tab-btn.active {
            background: #ffffff;
            color: #0f172a;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
        }
        .form-group {
            margin-bottom: 1rem;
        }
        label {
            display: block;
            font-size: 0.85rem;
            font-weight: 500;
            margin-bottom: 0.35rem;
            color: #334155;
        }
        input, select {
            width: 100%;
            padding: 0.6rem 0.75rem;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 0.95rem;
            outline: none;
            background: #ffffff;
            transition: border-color 0.15s ease;
        }
        input:focus, select:focus {
            border-color: #0f172a;
        }
        .badge {
            display: inline-block;
            padding: 0.2rem 0.55rem;
            border-radius: 9999px;
            font-size: 0.72rem;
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
        .submit-btn {
            width: 100%;
            padding: 0.7rem;
            margin-top: 0.5rem;
            border: none;
            border-radius: 8px;
            background: #0f172a;
            color: #ffffff;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.15s ease;
        }
        .submit-btn:hover {
            background: #1e293b;
        }
        .hidden {
            display: none;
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
        .user-box {
            text-align: center;
        }
        .user-box p {
            margin-bottom: 1rem;
            font-size: 0.95rem;
            color: #334155;
        }
    </style>
</head>
<body>
    <div class="container">
    <div class="card">
        @if (session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-error">
                {{ $errors->first() }}
            </div>
        @endif

        @auth
            <div class="user-box">
                <p>
                    Logged in as <strong>{{ auth()->user()->name }}</strong>
                    <span class="badge {{ auth()->user()->isAdmin() ? 'badge-admin' : 'badge-user' }}">
                        {{ auth()->user()->typeLabel() }} ({{ auth()->user()->user_type }})
                    </span>
                </p>
                <a href="{{ route(auth()->user()->isAdmin() ? 'admin.dashboard' : 'user.dashboard') }}" class="submit-btn" style="display:block; text-decoration:none; margin-bottom:0.5rem;">
                    Go to {{ auth()->user()->typeLabel() }} Dashboard
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="submit-btn">Logout</button>
                </form>
            </div>
        @else
            <div class="tabs">
                <button type="button" id="tab-login" class="tab-btn {{ old('_form') !== 'signup' ? 'active' : '' }}" onclick="showForm('login')">Login</button>
                <button type="button" id="tab-signup" class="tab-btn {{ old('_form') === 'signup' ? 'active' : '' }}" onclick="showForm('signup')">Sign Up</button>
            </div>

            <form id="form-login" method="POST" action="{{ route('login') }}" class="{{ old('_form') === 'signup' ? 'hidden' : '' }}">
                @csrf
                <input type="hidden" name="_form" value="login">
                <div class="form-group">
                    <label for="login-email">Email</label>
                    <input id="login-email" type="email" name="email" value="{{ old('_form') !== 'signup' ? old('email') : '' }}" required autofocus>
                </div>
                <div class="form-group">
                    <label for="login-password">Password</label>
                    <input id="login-password" type="password" name="password" required>
                </div>
                <button type="submit" class="submit-btn">Login</button>
            </form>

            <form id="form-signup" method="POST" action="{{ route('signup') }}" class="{{ old('_form') === 'signup' ? '' : 'hidden' }}">
                @csrf
                <input type="hidden" name="_form" value="signup">
                <div class="form-group">
                    <label for="signup-name">Name</label>
                    <input id="signup-name" type="text" name="name" value="{{ old('_form') === 'signup' ? old('name') : '' }}" required>
                </div>
                <div class="form-group">
                    <label for="signup-email">Email</label>
                    <input id="signup-email" type="email" name="email" value="{{ old('_form') === 'signup' ? old('email') : '' }}" required>
                </div>
                <div class="form-group">
                    <label for="signup-user-type">User Type</label>
                    <select id="signup-user-type" name="user_type" required>
                        <option value="2" {{ old('_form') === 'signup' && old('user_type') == '1' ? '' : 'selected' }}>User (2)</option>
                        @if (empty($hasAdmin))
                            <option value="1" {{ old('_form') === 'signup' && old('user_type') == '1' ? 'selected' : '' }}>Admin (1)</option>
                        @endif
                    </select>
                </div>
                <div class="form-group">
                    <label for="signup-password">Password</label>
                    <input id="signup-password" type="password" name="password" required>
                </div>
                <button type="submit" class="submit-btn">Sign Up</button>
            </form>
        @endauth
    </div>

    <div class="card">
        <h2 class="users-title">Users ({{ $users->count() }})</h2>
        @if ($users->isEmpty())
            <p class="empty-text">No users found.</p>
        @else
            <ul class="users-list">
                @foreach ($users as $user)
                    <li class="user-item">
                        <div>
                            <div class="user-name">{{ $user->name }}</div>
                            <div class="user-email">{{ $user->email }}</div>
                        </div>
                        <span class="badge {{ $user->isAdmin() ? 'badge-admin' : 'badge-user' }}">
                            {{ $user->typeLabel() }} ({{ $user->user_type }})
                        </span>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
    </div>

    <script>
        function showForm(type) {
            const loginForm = document.getElementById('form-login');
            const signupForm = document.getElementById('form-signup');
            const loginTab = document.getElementById('tab-login');
            const signupTab = document.getElementById('tab-signup');

            if (type === 'login') {
                loginForm.classList.remove('hidden');
                signupForm.classList.add('hidden');
                loginTab.classList.add('active');
                signupTab.classList.remove('active');
            } else {
                signupForm.classList.remove('hidden');
                loginForm.classList.add('hidden');
                signupTab.classList.add('active');
                loginTab.classList.remove('active');
            }
        }
    </script>
</body>
</html>
