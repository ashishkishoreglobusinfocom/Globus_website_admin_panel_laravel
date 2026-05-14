<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Globus Infocom</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { height: 100vh; overflow: hidden; font-family: 'Segoe UI', sans-serif; }

        .login-wrapper {
            display: flex;
            height: 100vh;
        }

        /* Left Side — Image */
        .login-left {
            flex: 1;
            position: relative;
            overflow: hidden;
        }
        .login-left img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
        }
        .login-left .overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(30,42,58,0.7) 0%, rgba(30,42,58,0.3) 100%);
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 40px;
        }
        .login-left .overlay h2 {
            color: #fff;
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 8px;
            text-shadow: 0 2px 8px rgba(0,0,0,0.3);
        }
        .login-left .overlay p {
            color: rgba(255,255,255,0.8);
            font-size: 14px;
            max-width: 380px;
        }

        /* Right Side — Form */
        .login-right {
            width: 420px;
            flex-shrink: 0;
            background: #fff;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 50px 40px;
            position: relative;
            box-shadow: -8px 0 32px rgba(0,0,0,0.08);
        }

        .login-logo {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 36px;
        }
        .login-logo img {
            height: 42px;
            object-fit: contain;
        }
        .login-logo .logo-placeholder {
            width: 42px;
            height: 42px;
            background: #1e2a3a;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-logo .brand-name {
            font-size: 18px;
            font-weight: 700;
            color: #1e2a3a;
            line-height: 1.2;
        }
        .login-logo .brand-sub {
            font-size: 11px;
            color: #6c757d;
        }

        .login-title {
            font-size: 22px;
            font-weight: 700;
            color: #1e2a3a;
            margin-bottom: 6px;
        }
        .login-subtitle {
            font-size: 13px;
            color: #6c757d;
            margin-bottom: 28px;
        }

        .form-label {
            font-size: 13px;
            font-weight: 500;
            color: #374151;
            margin-bottom: 5px;
        }
        .form-control {
            border: 1.5px solid #e5e7eb;
            border-radius: 8px;
            padding: 10px 14px;
            font-size: 14px;
            transition: all 0.2s;
        }
        .form-control:focus {
            border-color: #4f8ef7;
            box-shadow: 0 0 0 3px rgba(79,142,247,0.12);
        }
        .input-group .form-control { border-right: none; }
        .input-group .btn-outline-secondary {
            border: 1.5px solid #e5e7eb;
            border-left: none;
            border-radius: 0 8px 8px 0;
            color: #6c757d;
            background: #fff;
        }
        .input-group .btn-outline-secondary:hover { background: #f9fafb; }

        .btn-login {
            background: #1e2a3a;
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 12px;
            font-size: 14px;
            font-weight: 600;
            width: 100%;
            transition: all 0.2s;
            letter-spacing: 0.3px;
        }
        .btn-login:hover {
            background: #2d3f53;
            color: #fff;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(30,42,58,0.3);
        }

        .footer-text {
            position: absolute;
            bottom: 20px;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 11px;
            color: #9ca3af;
        }

        @media (max-width: 768px) {
            .login-left { display: none; }
            .login-right { width: 100%; padding: 40px 24px; }
        }
    </style>
</head>
<body>

<div class="login-wrapper">

    {{-- Left Side --}}
    <div class="login-left">
        <img src="{{ asset('storage/login/New-Building.avif') }}" alt="Globus Infocom">
        <div class="overlay">
            <h2>Welcome to Admin Panel</h2>
            <p>Manage your content, products, catalogs and more from one place.</p>
        </div>
    </div>

    {{-- Right Side --}}
    <div class="login-right">

        {{-- Logo --}}
        <div class="login-logo">
            @if(\App\Models\Setting::get('logo'))
                <img src="{{ asset('storage/' . \App\Models\Setting::get('logo')) }}" alt="Logo">
            @else
                <div class="logo-placeholder">
                    <i class="bi bi-hexagon-fill" style="color:#4f8ef7;font-size:20px;"></i>
                </div>
            @endif
            <div>
                <div class="brand-name">Globus Infocom</div>
                <div class="brand-sub">Admin Panel</div>
            </div>
        </div>

        <div class="login-title">Sign in</div>
        <div class="login-subtitle">Enter your credentials to access the panel</div>

        {{-- Errors --}}
        @if($errors->any())
            <div class="alert alert-danger mb-3" style="font-size:13px;border-radius:8px;">
                <i class="bi bi-exclamation-circle me-2"></i>
                {{ $errors->first() }}
            </div>
        @endif

        {{-- Form --}}
        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                       value="{{ old('email') }}" placeholder="you@example.com" autofocus>
            </div>

            <div class="mb-4">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <input type="password" name="password" id="passwordField"
                           class="form-control @error('password') is-invalid @enderror"
                           placeholder="Enter your password">
                    <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                        <i class="bi bi-eye" id="eyeIcon"></i>
                    </button>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label class="form-check-label" for="remember" style="font-size:13px;">Remember me</label>
                </div>
                @if(Route::has('password.request'))
                <a href="{{ route('password.request') }}" style="font-size:13px;color:#4f8ef7;text-decoration:none;">
                    Forgot password?
                </a>
                @endif
            </div>

            <button type="submit" class="btn-login">
                <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
            </button>
        </form>

        <div class="footer-text">
            &copy; {{ now()->year }} Globus Infocom. All rights reserved.
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"></script>
<script>
// Password toggle
document.getElementById('togglePassword').addEventListener('click', function() {
    const field = document.getElementById('passwordField');
    const icon = document.getElementById('eyeIcon');
    if (field.type === 'password') {
        field.type = 'text';
        icon.className = 'bi bi-eye-slash';
    } else {
        field.type = 'password';
        icon.className = 'bi bi-eye';
    }
});
</script>

</body>
</html>