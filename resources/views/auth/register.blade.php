<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register — E-Commerce Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .auth-card {
            width: 100%;
            max-width: 440px;
            border: none;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        .auth-header {
            background: linear-gradient(135deg, #2c3e50, #34495e);
            border-radius: 16px 16px 0 0;
            padding: 28px 32px;
            text-align: center;
        }
        .auth-body {
            padding: 32px;
        }
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102,126,234,0.25);
        }
        .btn-register {
            background: linear-gradient(135deg, #667eea, #764ba2);
            border: none;
            padding: 12px;
            font-size: 1rem;
            font-weight: 600;
        }
        .btn-register:hover {
            background: linear-gradient(135deg, #5a6fd6, #6a4292);
            transform: translateY(-1px);
            box-shadow: 0 4px 15px rgba(102,126,234,0.4);
        }
        .divider {
            text-align: center;
            position: relative;
            margin: 20px 0;
        }
        .divider::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0; right: 0;
            height: 1px;
            background: #dee2e6;
        }
        .divider span {
            background: #fff;
            padding: 0 12px;
            color: #adb5bd;
            font-size: 0.85rem;
            position: relative;
        }
        .password-strength {
            height: 4px;
            border-radius: 2px;
            transition: all 0.3s;
        }
    </style>
</head>
<body>

<div class="auth-card card mx-3">

    {{-- Header --}}
    <div class="auth-header">
        <i class="bi bi-person-plus text-white" style="font-size: 2.5rem;"></i>
        <h4 class="text-white mt-2 mb-0 fw-bold">Create Account</h4>
        <p class="text-white-50 mb-0 mt-1">Join us today — it's free!</p>
    </div>

    {{-- Body --}}
    <div class="auth-body">

        {{-- Errors --}}
        @if($errors->any())
        <div class="alert alert-danger py-2">
            <i class="bi bi-exclamation-circle me-2"></i>
            <ul class="mb-0 ps-3">
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf

            {{-- Name --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">Full Name</label>
                <div class="input-group">
                    <span class="input-group-text bg-light">
                        <i class="bi bi-person text-muted"></i>
                    </span>
                    <input type="text"
                           name="name"
                           class="form-control @error('name') is-invalid @enderror"
                           placeholder="John Doe"
                           value="{{ old('name') }}"
                           required autofocus>
                </div>
                @error('name')
                <div class="text-danger small mt-1"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>
                @enderror
            </div>

            {{-- Email --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">Email Address</label>
                <div class="input-group">
                    <span class="input-group-text bg-light">
                        <i class="bi bi-envelope text-muted"></i>
                    </span>
                    <input type="email"
                           name="email"
                           class="form-control @error('email') is-invalid @enderror"
                           placeholder="you@example.com"
                           value="{{ old('email') }}"
                           required>
                </div>
                @error('email')
                <div class="text-danger small mt-1"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>
                @enderror
            </div>

            {{-- Password --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">Password</label>
                <div class="input-group">
                    <span class="input-group-text bg-light">
                        <i class="bi bi-lock text-muted"></i>
                    </span>
                    <input type="password"
                           name="password"
                           id="passwordField"
                           class="form-control"
                           placeholder="Min. 6 characters"
                           oninput="checkStrength(this.value)"
                           required>
                    <button class="btn btn-outline-secondary" type="button" onclick="togglePass('passwordField','eyeIcon1')">
                        <i class="bi bi-eye" id="eyeIcon1"></i>
                    </button>
                </div>
                {{-- Strength bar --}}
                <div class="mt-1">
                    <div id="strengthBar" class="password-strength bg-secondary" style="width:0%"></div>
                    <small id="strengthText" class="text-muted"></small>
                </div>
            </div>

            {{-- Confirm Password --}}
            <div class="mb-4">
                <label class="form-label fw-semibold">Confirm Password</label>
                <div class="input-group">
                    <span class="input-group-text bg-light">
                        <i class="bi bi-lock-fill text-muted"></i>
                    </span>
                    <input type="password"
                           name="password_confirmation"
                           id="confirmField"
                           class="form-control"
                           placeholder="Re-enter password"
                           required>
                    <button class="btn btn-outline-secondary" type="button" onclick="togglePass('confirmField','eyeIcon2')">
                        <i class="bi bi-eye" id="eyeIcon2"></i>
                    </button>
                </div>
            </div>

            {{-- Submit --}}
            <button type="submit" class="btn btn-register btn-primary w-100 text-white">
                <i class="bi bi-person-check me-2"></i>Create Account
            </button>
        </form>

        <div class="divider"><span>OR</span></div>

        <div class="text-center">
            <p class="text-muted mb-0">Already have an account?
                <a href="{{ route('login') }}" class="fw-semibold text-decoration-none" style="color:#667eea;">
                    Login here
                </a>
            </p>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function togglePass(fieldId, iconId) {
    let f = document.getElementById(fieldId);
    let i = document.getElementById(iconId);
    if (f.type === 'password') {
        f.type = 'text';
        i.className = 'bi bi-eye-slash';
    } else {
        f.type = 'password';
        i.className = 'bi bi-eye';
    }
}

function checkStrength(val) {
    let bar  = document.getElementById('strengthBar');
    let text = document.getElementById('strengthText');
    if (val.length === 0) {
        bar.style.width = '0%';
        text.textContent = '';
        return;
    }
    let score = 0;
    if (val.length >= 6)  score++;
    if (val.length >= 10) score++;
    if (/[A-Z]/.test(val)) score++;
    if (/[0-9]/.test(val)) score++;
    if (/[^A-Za-z0-9]/.test(val)) score++;

    let levels = [
        { w: '20%', cls: 'bg-danger',  label: 'Very Weak' },
        { w: '40%', cls: 'bg-warning', label: 'Weak' },
        { w: '60%', cls: 'bg-info',    label: 'Fair' },
        { w: '80%', cls: 'bg-primary', label: 'Strong' },
        { w: '100%',cls: 'bg-success', label: 'Very Strong' },
    ];
    let lvl = levels[Math.min(score - 1, 4)];
    bar.style.width = lvl.w;
    bar.className   = 'password-strength ' + lvl.cls;
    text.textContent = lvl.label;
    text.className  = 'small ' + lvl.cls.replace('bg-', 'text-');
}
</script>
</body>
</html>