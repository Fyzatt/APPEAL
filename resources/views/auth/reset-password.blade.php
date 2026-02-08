<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password</title>
    <link rel="stylesheet" href="reset-password.css">
</head>
<body>
    <div class="container">
        <div class="login-card">
            <div class="login-header">
                <h1 class="login-title">Reset Password</h1>
                <p class="login-subtitle">Masukkan password baru</p>
            </div>

            <form class="login-form" method="POST" action="/reset-password" id="resetForm">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-input" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Password Baru</label>
                    <input type="password" id="password" name="password" class="form-input" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Konfirmasi Password</label>
                    <input type="password" id="confirm" name="password_confirmation" class="form-input" required>
                </div>

                <button class="submit-button">Reset Password</button>

                <div class="login-footer">
                    <a href="/login" class="login-link">Kembali ke Login</a>
                </div>
            </form>

            <div id="toast" class="toast"></div>
        </div>
    </div>

    <script src="reset-password.js"></script>
</body>
</html>