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
            padding: 1.5rem;
        }

        /* Welcome Screen */
        .welcome {
            text-align: center;
        }

        .icon {
            font-size: 3rem;
            margin-bottom: 1rem;
        }

        .welcome h1 {
            font-size: 2rem;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 0.5rem;
        }

        .welcome p {
            font-size: 1rem;
            color: #64748b;
            margin-bottom: 2rem;
        }

        .buttons {
            display: flex;
            gap: 0.75rem;
            justify-content: center;
        }

        /* Card (for forms) */
        .card {
            width: 100%;
            max-width: 400px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 2rem;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.07);
        }

        .card-header {
            text-align: center;
            margin-bottom: 1.5rem;
        }

        .card-header h2 {
            font-size: 1.3rem;
            font-weight: 700;
            color: #0f172a;
        }

        .card-header p {
            font-size: 0.85rem;
            color: #64748b;
            margin-top: 0.25rem;
        }

        .back-link {
            display: inline-block;
            margin-bottom: 1.25rem;
            font-size: 0.85rem;
            color: #64748b;
            text-decoration: none;
            cursor: pointer;
        }

        .back-link:hover {
            color: #0f172a;
        }

        /* Form */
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
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }

        /* Buttons */
        .btn {
            padding: 0.65rem 1.5rem;
            border-radius: 8px;
            font-size: 0.95rem;
            font-weight: 600;
            text-decoration: none;
            border: none;
            cursor: pointer;
            display: inline-block;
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

        .btn-block {
            width: 100%;
            text-align: center;
            margin-top: 0.5rem;
        }

        /* Alerts */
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

        /* Badge */
        .badge {
            display: inline-block;
            padding: 0.2rem 0.55rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .badge-admin { background: #fef3c7; color: #92400e; }
        .badge-user  { background: #dbeafe; color: #1e40af; }

        /* Logged-in state */
        .logged-in {
            text-align: center;
        }

        .logged-in p {
            font-size: 0.95rem;
            color: #334155;
            margin-bottom: 1rem;
        }

        /* Hidden */
        .hidden { display: none; }
    </style>
</head>
<body>

    @if ($errors->any() || session('status'))
        {{-- If there are errors/status, show the right form directly --}}
    @endif

    @auth
        {{-- Already logged in --}}
        <div class="card">
            <div class="card-header">
                <div style="font-size:2rem; margin-bottom:0.5rem;">🎓</div>
                <h2>{{ config('app.name', 'Student') }}</h2>
            </div>

            @if (session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
            @endif

            <div class="logged-in">
                <p>
                    Welcome back, <strong>{{ auth()->user()->name }}</strong>
                    <span class="badge {{ auth()->user()->isAdmin() ? 'badge-admin' : 'badge-user' }}">
                        {{ auth()->user()->typeLabel() }}
                    </span>
                </p>
                <a href="{{ route(auth()->user()->isAdmin() ? 'admin.dashboard' : 'user.dashboard') }}"
                   class="btn btn-primary btn-block" style="display:block; margin-bottom:0.5rem;">
                    Go to Dashboard
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline btn-block">Logout</button>
                </form>
            </div>
        </div>

    @else

        {{-- Determine which panel to show on load --}}
        @php
            $showPanel = old('_form', session('_form', 'welcome'));
            if ($errors->any() && old('_form')) {
                $showPanel = old('_form'); // 'login' or 'signup'
            }
        @endphp

        {{-- Welcome Panel --}}
        <div id="panel-welcome" class="welcome {{ $showPanel !== 'welcome' ? 'hidden' : '' }}">
            <div class="icon">🎓</div>
            <h1>{{ config('app.name', 'Student') }}</h1>
            <p>Manage your student records with ease.</p>

            @if (session('status'))
                <div class="alert alert-success" style="max-width:400px; margin:0 auto 1rem;">
                    {{ session('status') }}
                </div>
            @endif

            <div class="buttons">
                <button class="btn btn-primary" onclick="showPanel('login')">Login</button>
                <button class="btn btn-outline" onclick="showPanel('signup')">Sign Up</button>
            </div>
        </div>

        {{-- Login Panel --}}
        <div id="panel-login" class="card {{ $showPanel !== 'login' ? 'hidden' : '' }}">
            <span class="back-link" onclick="showPanel('welcome')">← Back</span>

            <div class="card-header">
                <h2>Welcome back</h2>
                <p>Login to your account</p>
            </div>

            @if ($errors->any() && old('_form') === 'login')
                <div class="alert alert-error">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <input type="hidden" name="_form" value="login">

                <div class="form-group">
                    <label for="login-email">Email</label>
                    <input id="login-email" type="email" name="email"
                           value="{{ old('_form') === 'login' ? old('email') : '' }}"
                           required autofocus>
                </div>

                <div class="form-group">
                    <label for="login-password">Password</label>
                    <input id="login-password" type="password" name="password" required>
                </div>

                <button type="submit" class="btn btn-primary btn-block">Login</button>
            </form>

            <p style="text-align:center; margin-top:1rem; font-size:0.85rem; color:#64748b;">
                No account?
                <span style="color:#2563eb; cursor:pointer; font-weight:600;"
                      onclick="showPanel('signup')">Sign Up</span>
            </p>
        </div>

        {{-- Sign Up Panel --}}
        <div id="panel-signup" class="card {{ $showPanel !== 'signup' ? 'hidden' : '' }}">
            <span class="back-link" onclick="showPanel('welcome')">← Back</span>

            <div class="card-header">
                <h2>Create account</h2>
                <p>Fill in your details below</p>
            </div>

            @if ($errors->any() && old('_form') === 'signup')
                <div class="alert alert-error">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('signup') }}">
                @csrf
                <input type="hidden" name="_form" value="signup">

                <div class="form-group">
                    <label for="signup-name">Name</label>
                    <input id="signup-name" type="text" name="name"
                           value="{{ old('_form') === 'signup' ? old('name') : '' }}" required>
                </div>

                <div class="form-group">
                    <label for="signup-email">Email</label>
                    <input id="signup-email" type="email" name="email"
                           value="{{ old('_form') === 'signup' ? old('email') : '' }}" required>
                </div>

                <div class="form-group">
                    <label for="signup-user-type">Account Type</label>
                    <select id="signup-user-type" name="user_type" required>
                        <option value="2" {{ old('user_type') == '2' ? 'selected' : '' }}>User</option>
                        @if (empty($hasAdmin))
                            <option value="1" {{ old('user_type') == '1' ? 'selected' : '' }}>Admin</option>
                        @endif
                    </select>
                </div>

                <div class="form-group">
                    <label for="signup-password">Password</label>
                    <input id="signup-password" type="password" name="password" required>
                </div>

                <button type="submit" class="btn btn-primary btn-block">Create Account</button>
            </form>

            <p style="text-align:center; margin-top:1rem; font-size:0.85rem; color:#64748b;">
                Already have an account?
                <span style="color:#2563eb; cursor:pointer; font-weight:600;"
                      onclick="showPanel('login')">Login</span>
            </p>
        </div>

    @endauth

    <script>
        function showPanel(name) {
            ['welcome', 'login', 'signup'].forEach(function(p) {
                var el = document.getElementById('panel-' + p);
                if (el) el.classList.add('hidden');
            });
            var target = document.getElementById('panel-' + name);
            if (target) target.classList.remove('hidden');
        }
    </script>

</body>
</html>
