<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login – RiskChain</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background: #0f1117; min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .auth-card { background: #161b22; border: 1px solid #21262d; border-radius: 16px; width: 100%; max-width: 420px; padding: 2rem; }
        .brand { font-size: 1.8rem; font-weight: 800; background: linear-gradient(135deg, #0d6efd, #6f42c1); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
    </style>
</head>
<body>
<div class="auth-card">
    <div class="text-center mb-4">
        <div class="brand">⛓ RiskChain</div>
        <p class="text-muted small mt-1">Global Supply Chain Intelligence</p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger py-2">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <div class="mb-3 form-check">
            <input type="checkbox" class="form-check-input" name="remember" id="remember">
            <label class="form-check-label small" for="remember">Remember me</label>
        </div>
        <button type="submit" class="btn btn-primary w-100">
            <i class="fas fa-sign-in-alt me-2"></i>Login
        </button>
    </form>

    <div class="text-center mt-3">
        <span class="text-muted small">Don't have an account? </span>
        <a href="{{ route('register') }}" class="small">Register</a>
    </div>

    <div class="mt-4 p-3 rounded" style="background:#1c2128; font-size:.78rem; color:#8b949e;">
        <strong class="text-info">Demo accounts:</strong><br>
        Admin: admin@riskchain.com / admin123<br>
        User: user@riskchain.com / user1234
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
