<!-- Deklarasi tipe dokumen HTML5 -->
<!DOCTYPE html>
<!-- Tag html dengan bahasa Indonesia -->
<html lang="id">
<head>
    <!-- Mengatur karakter set ke UTF-8 untuk mendukung berbagai bahasa -->
    <meta charset="UTF-8">
    <!-- Viewport meta untuk responsive design yang sesuai dengan ukuran layar device -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Judul halaman yang ditampilkan di tab browser -->
    <title>Login - Selamat Datang</title>
    <!-- Link ke file CSS eksternal untuk styling halaman -->
    <link rel="stylesheet" href="login.css">
</head>
<body>
    <!-- Container utama yang membungkus seluruh konten -->
    <div class="container">
        <!-- Card untuk form login -->
        <div class="login-card">
            <!-- Header section dari card login -->
            <div class="login-header">
                <!-- Judul utama form login -->
                <h1 class="login-title">Selamat Datang</h1>
                <!-- Subtitle/deskripsi singkat di bawah judul -->
                <p class="login-subtitle">Silakan login untuk melanjutkan</p>
            </div>

            <!-- Form login dengan ID untuk referensi JavaScript -->
            <form id="loginForm" class="login-form" method="POST" action="{{ route('login') }}">
                <!-- CSRF Token untuk proteksi dari cross-site request forgery attack -->
                @csrf
                
                <!-- Menampilkan error dari server jika ada -->
                @if ($errors->any())
                    <div style="background-color: #fee; border: 1px solid #fcc; padding: 12px; border-radius: 6px; margin-bottom: 20px;">
                        <strong style="color: #c33; display: block; margin-bottom: 8px;">Login Gagal:</strong>
                        <ul style="margin: 0; padding-left: 20px; color: #c33;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                
                <!-- Kelompok form untuk input username -->
                <div class="form-group">
                    <!-- Label untuk field username -->
                    <label for="username" class="form-label">Username</label>
                    <!-- Input untuk username dengan validasi required -->
                    <input 
                        type="text" 
                        id="username" 
                        name="username"
                        class="form-input" 
                        placeholder="Masukkan username"
                        value="{{ old('username') }}"
                        required
                    >
                </div>

                <!-- Kelompok form untuk input password -->
                <div class="form-group">
                    <!-- Label untuk field password -->
                    <label for="password" class="form-label">Password</label>
                    <!-- Input password dengan validasi required -->
                    <input 
                        type="password" 
                        id="password" 
                        name="password"
                        class="form-input" 
                        placeholder="Masukkan password"
                        required
                    >
                </div>

                <!-- Form options container untuk checkbox dan forgot password link -->
                <div class="form-options">
                    <!-- Kelompok checkbox untuk remember me -->
                    <div class="checkbox-group">
                        <!-- Input checkbox dengan ID remember -->
                        <input 
                            type="checkbox" 
                            id="remember" 
                            class="form-checkbox"
                        >
                        <!-- Label untuk checkbox remember me -->
                        <label for="remember" class="checkbox-label">Ingat saya</label>
                    </div>
                    <!-- Link untuk halaman lupa password menggunakan route helper Laravel -->
                    <a href="{{ route('password.request') }}" class="forgot-link">Lupa password?</a>
                </div>

                <!-- Tombol submit untuk mengirim form login -->
                <button type="submit" class="submit-button">Masuk</button>

                <!-- Footer section dengan link untuk registrasi jika belum punya akun -->
                <div class="login-footer">
                    Belum punya akun? 
                    <!-- Link ke halaman register menggunakan route helper Laravel -->
                    <a href="{{ route('register') }}" class="login-link">Daftar sekarang</a>
                </div>
            </form>

            <!-- Elemen div untuk menampilkan notifikasi toast (pesan alert) -->
            <div id="toast" class="toast"></div>
        </div>
    </div>

    <!-- Memuat file JavaScript eksternal untuk fungsi form -->
    <script src="login.js"></script>
</body>
</html>