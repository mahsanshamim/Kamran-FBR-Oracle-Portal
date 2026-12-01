<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - FBR Invoice Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 40%, #3b82f6 100%);
            color: #333;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .login-card {
            width: 100%;
            max-width: 420px;
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 24px 60px rgba(15, 23, 42, 0.16);
            overflow: hidden;
        }
        .login-header {
            background: #1d4ed8;
            color: white;
            padding: 2rem 1.75rem;
        }
        .login-body {
            padding: 2rem 1.75rem;
        }
        .login-footer {
            padding: 1rem 1.75rem 2rem;
        }
        .form-control:focus {
            border-color: #1d4ed8;
            box-shadow: 0 0 0 0.25rem rgba(59, 130, 246, 0.2);
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="login-header text-center">
            <h2 class="mb-1">Welcome back</h2>
            <p class="mb-0 opacity-75">Sign in to access the invoice portal.</p>
        </div>
        <div class="login-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form method="POST" action="{{ route('login.submit') }}">
                @csrf

                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" class="form-control" id="username" name="username" value="{{ old('username') }}" required autofocus>
                    @error('username')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-primary btn-lg">Sign in</button>
                </div>
            </form>
        </div>
        {{-- <div class="login-footer text-center text-muted small">
            Use your application email and password to continue.<br>
            <span class="mt-2 d-block">Don't have an account? <a href="{{ route('register') }}" class="text-primary fw-bold text-decoration-none">Register here</a></span>
        </div> --}}
    </div>
</body>
</html>
