<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            width: 100%;
            max-width: 400px;
            border: none;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.4);
        }
        .login-header {
            background: linear-gradient(135deg, #1a252f, #2c3e50);
            border-radius: 16px 16px 0 0;
            padding: 32px;
            text-align: center;
        }
        .login-body { padding: 32px; }
        .form-control:focus {
            border-color: #2c3e50;
            box-shadow: 0 0 0 0.2rem rgba(44,62,80,0.25);
        }
        .btn-admin {
            background: linear-gradient(135deg, #2c3e50, #34495e);
            border: none;
            padding: 12px;
            font-weight: 600;
        }
        .btn-admin:hover {
            background: linear-gradient(135deg, #1a252f, #2c3e50);
            transform: translateY(-1px);
        }
    </style>
</head>
<body>

<div class="login-card card mx-3">
    <div class="login-header">
        <i class="bi bi-shield-lock text-white" style="font-size:2.5rem;"></i>
        <h4 class="text-white mt-2 mb-0 fw-bold">Admin Panel</h4>
        <p class="text-white-50 mb-0 mt-1">E-Commerce Shop</p>
    </div>

    <div class="login-body">

        @if(session('success'))
        <div class="alert alert-success py-2">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
        </div>
        @endif

        @if($errors->any())
        <div class="alert alert-danger py-2">
            <i class="bi bi-exclamation-circle me-2"></i>{{ $errors->first() }}
        </div>
        @endif

        <form method="POST" action="{{ route('admin.login.post') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-semibold">Email Address</label>
                <div class="input-group">
                    <span class="input-group-text bg-light">
                        <i class="bi bi-envelope text-muted"></i>
                    </span>
                    <input type="email" name="email"
                           class="form-control @error('email') is-invalid @enderror"
                           placeholder="admin@example.com"
                           value="{{ old('email') }}"
                           required autofocus>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Password</label>
                <div class="input-group">
                    <span class="input-group-text bg-light">
                        <i class="bi bi-lock text-muted"></i>
                    </span>
                    <input type="password" name="password" id="passField"
                           class="form-control"
                           placeholder="••••••••"
                           required>
                    <button class="btn btn-outline-secondary" type="button"
                            onclick="togglePass()">
                        <i class="bi bi-eye" id="eyeIcon"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn btn-admin btn-dark w-100 text-white">
                <i class="bi bi-box-arrow-in-right me-2"></i>Login to Admin Panel
            </button>
        </form>

        <div class="text-center mt-3">
            <a href="{{ route('home') }}" class="text-muted text-decoration-none small">
                <i class="bi bi-arrow-left me-1"></i>Back to Shop
            </a>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function togglePass() {
    let f = document.getElementById('passField');
    let i = document.getElementById('eyeIcon');
    f.type = f.type === 'password' ? 'text' : 'password';
    i.className = f.type === 'password' ? 'bi bi-eye' : 'bi bi-eye-slash';
}
</script>
</body>
</html>