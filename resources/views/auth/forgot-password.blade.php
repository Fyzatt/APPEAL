<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password</title>
    <link rel="stylesheet" href="forgot-password.css">
</head>
<body>
    <div class="container">
        <div class="login-card">
            <div class="login-header">
                <h1 class="login-title">Lupa Password</h1>
                <p class="login-subtitle">Masukkan email untuk reset password</p>
            </div>

            <form class="login-form" method="POST" action="/forgot-password" id="forgotForm">
                @csrf
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input 
                        type="email"
                        name="email"
                        id="email"
                        class="form-input"
                        placeholder="nama@email.com"
                        required
                    >
                </div>

                <button class="submit-button">Kirim Token</button>

                <div class="login-footer">
                    <a href="/login" class="login-link">Kembali ke Login</a>
                </div>
            </form>

            @if(session('token'))
                <div class="token-box">
                    <p><b>Token Reset:</b></p>
                    <code>{{ session('token') }}</code>
                    <p class="hint">
                        Buka: <br>
                        <b>/reset-password/{{ session('token') }}</b>
                    </p>
                </div>
            @endif

            <div id="toast" class="toast"></div>
        </div>
    </div>

    <script src="forgot-password.js"></script>
</body>
</html>
