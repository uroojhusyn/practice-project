<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }} - Write Article</title>
    <style>
        *{box-sizing:border-box;margin:0;padding:0;font-family:system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,sans-serif}
        body{min-height:100vh;background:#f1f5f9;color:#0f172a;padding:2rem 1rem;display:flex;flex-direction:column;align-items:center}
        .page-header{width:100%;max-width:680px;display:flex;justify-content:space-between;align-items:center;margin-bottom:1.5rem}
        .page-header h1{font-size:1.4rem;font-weight:700}
        .card{width:100%;max-width:680px;background:#fff;border:1px solid #e2e8f0;border-radius:12px;padding:2rem;box-shadow:0 2px 8px rgba(0,0,0,.05)}
        .alert{padding:.65rem .9rem;border-radius:8px;font-size:.875rem;margin-bottom:1rem}
        .alert-error{background:#fef2f2;color:#b91c1c;border:1px solid #fecaca}
        .form-group{margin-bottom:1.1rem}
        label{display:block;font-size:.85rem;font-weight:500;margin-bottom:.35rem;color:#334155}
        input,textarea{width:100%;padding:.6rem .75rem;border:1px solid #cbd5e1;border-radius:8px;font-size:.95rem;outline:none;background:#fff;transition:border-color .15s;resize:vertical}
        input:focus,textarea:focus{border-color:#2563eb;box-shadow:0 0 0 3px rgba(37,99,235,.1)}
        textarea{min-height:220px;line-height:1.6}
        .field-error{color:#b91c1c;font-size:.8rem;margin-top:.25rem}
        .hint{font-size:.8rem;color:#94a3b8;margin-top:.25rem}
        .btn{padding:.6rem 1.2rem;border:none;border-radius:8px;font-size:.9rem;font-weight:600;cursor:pointer;text-decoration:none;display:inline-block;transition:opacity .15s}
        .btn:hover{opacity:.85}
        .btn-primary{background:#2563eb;color:#fff}
        .btn-secondary{background:#f1f5f9;color:#0f172a}
        .form-footer{display:flex;gap:.75rem;margin-top:.5rem}
    </style>
</head>
<body>

    <div class="page-header">
        <h1>✏️ Write Article</h1>
        <a href="{{ route('articles.index') }}" class="btn btn-secondary">← Back</a>
    </div>

    <div class="card">
        @if($errors->any())
            <div class="alert alert-error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('articles.store') }}">
            @csrf

            <div class="form-group">
                <label for="title">Title</label>
                <input id="title" type="text" name="title" value="{{ old('title') }}" required autofocus placeholder="Enter article title">
                @error('title')<div class="field-error">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label for="body">Content</label>
                <textarea id="body" name="body" required placeholder="Write your article here...">{{ old('body') }}</textarea>
                <div class="hint">Minimum 10 characters. Your article will be reviewed by an admin before publishing.</div>
                @error('body')<div class="field-error">{{ $message }}</div>@enderror
            </div>

            <div class="form-footer">
                <button type="submit" class="btn btn-primary">Submit for Review</button>
                <a href="{{ route('articles.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>

</body>
</html>
