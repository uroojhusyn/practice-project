<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Student') }} - Add User</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; }
        body { min-height: 100vh; background: #f1f5f9; color: #0f172a; padding: 2rem 1rem; display: flex; flex-direction: column; align-items: center; }

        .page-header { width: 100%; max-width: 520px; display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; }
        .page-header h1 { font-size: 1.4rem; font-weight: 700; }

        .card { width: 100%; max-width: 520px; background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 2rem; box-shadow: 0 2px 8px rgba(0,0,0,0.05); }

        .alert { padding: 0.65rem 0.9rem; border-radius: 8px; font-size: 0.875rem; margin-bottom: 1rem; }
        .alert-error { background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca; }

        .form-group { margin-bottom: 1.1rem; }
        label { display: block; font-size: 0.85rem; font-weight: 500; margin-bottom: 0.35rem; color: #334155; }
        input, select { width: 100%; padding: 0.6rem 0.75rem; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.95rem; outline: none; background: #fff; transition: border-color 0.15s; }
        input:focus, select:focus { border-color: #2563eb; box-shadow: 0 0 0 3px rgba(37,99,235,0.1); }
        .field-error { color: #b91c1c; font-size: 0.8rem; margin-top: 0.25rem; }

        .btn { padding: 0.6rem 1.2rem; border: none; border-radius: 8px; font-size: 0.9rem; font-weight: 600; cursor: pointer; text-decoration: none; display: inline-block; transition: opacity 0.15s; }
        .btn:hover { opacity: 0.85; }
        .btn-primary   { background: #2563eb; color: #fff; }
        .btn-secondary { background: #f1f5f9; color: #0f172a; }

        .form-footer { display: flex; gap: 0.75rem; margin-top: 0.5rem; }

        .hint { font-size: 0.8rem; color: #94a3b8; margin-top: 0.25rem; }
    </style>
</head>
<body>

    <div class="page-header">
        <h1>Add New User</h1>
        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">← Back</a>
    </div>

    <div class="card">
        @if ($errors->any())
            <div class="alert alert-error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('admin.users.store') }}">
            @csrf

            <div class="form-group">
                <label for="name">Full Name</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus>
                @error('name') <div class="field-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required>
                @error('email') <div class="field-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="user_type">Role</label>
                <select id="user_type" name="user_type" required>
                    <option value="2" {{ old('user_type', '2') == '2' ? 'selected' : '' }}>User</option>
                    <option value="1" {{ old('user_type') == '1' ? 'selected' : '' }}>Admin</option>
                </select>
                @error('user_type') <div class="field-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input id="password" type="password" name="password" required>
                <div class="hint">Minimum 6 characters</div>
                @error('password') <div class="field-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-footer">
                <button type="submit" class="btn btn-primary">Create User</button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>

</body>
</html>
