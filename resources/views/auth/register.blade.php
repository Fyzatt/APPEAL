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
    <title>Sign Up - Daftar Akun Baru</title>
    <!-- Link ke file CSS eksternal untuk styling halaman -->
    <link rel="stylesheet" href="register.css">
</head>
<body>
    <!-- Container utama yang membungkus seluruh konten -->
    <div class="container">
        <!-- Card untuk form pendaftaran -->
        <div class="signup-card">
            <!-- Header section dari card pendaftaran -->
            <div class="signup-header">
                <!-- Judul utama form pendaftaran -->
                <h1 class="signup-title">Buat Akun Baru</h1>
                <!-- Subtitle/deskripsi singkat di bawah judul -->
                <p class="signup-subtitle">Daftar untuk memulai</p>
            </div>

            <!-- Form pendaftaran dengan ID untuk referensi JavaScript -->
            <form id="signupForm" class="signup-form" method="POST" action="{{ route('register') }}">
                <!-- CSRF Token untuk proteksi dari cross-site request forgery attack -->
                @csrf
                
                <!-- Menampilkan error validation dari server jika ada -->
                @if ($errors->any())
                    <div style="background-color: #fee; border: 1px solid #fcc; padding: 12px; border-radius: 6px; margin-bottom: 20px;">
                        <strong style="color: #c33; display: block; margin-bottom: 8px;">Terjadi Kesalahan:</strong>
                        <ul style="margin: 0; padding-left: 20px; color: #c33;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                
                <!-- Kelompok form untuk input nama lengkap -->
                <div class="form-group">
                    <!-- Label untuk field nama lengkap -->
                    <label for="name" class="form-label">Nama</label>
                    <!-- Input text untuk nama dengan validasi required -->
                    <input 
                        type="text" 
                        id="name" 
                        name="name"
                        class="form-input" 
                        placeholder="Masukkan nama anda"
                        required
                    >
                </div>

                <div class="form-group">
                    <!-- Label untuk field username -->
                    <label for="username" class="form-label">Username</label>
                    <!-- Input text untuk username dengan validasi required -->
                    <input 
                        type="text" 
                        id="username" 
                        name="username"
                        class="form-input" 
                        placeholder="Masukkan username"
                        required
                    >
                </div>

                <!-- Kelompok form untuk input email -->
                <div class="form-group">
                    <!-- Label untuk field email -->
                    <label for="email" class="form-label">Email</label>
                    <!-- Input email dengan validasi format email dan required -->
                    <input 
                        type="email" 
                        id="email" 
                        name="email"
                        class="form-input" 
                        placeholder="nama@email.com"
                        required
                    >
                </div>

                <!-- Kelompok form untuk input password -->
                <div class="form-group">
                    <!-- Label untuk field password -->
                    <label for="password" class="form-label">Password</label>
                    <!-- Input password dengan validasi minimum 8 karakter dan required -->
                    <input 
                        type="password" 
                        id="password" 
                        name="password"
                        class="form-input" 
                        placeholder="Minimal 8 karakter"
                        minlength="8"
                        required
                    >
                </div>

                <!-- Kelompok form untuk input konfirmasi password -->
                <div class="form-group">
                    <!-- Label untuk field konfirmasi password -->
                    <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                    <!-- Input password untuk validasi dengan minimum 8 karakter dan required -->
                    <input 
                        type="password" 
                        id="password_confirmation" 
                        name="password_confirmation"
                        class="form-input" 
                        placeholder="Masukkan password lagi"
                        minlength="8"
                        required
                    >
                </div>


                <!-- Tombol submit untuk mengirim form pendaftaran -->
                <button type="submit" class="submit-button">Daftar</button>

                <!-- Footer section dengan link untuk login jika sudah punya akun -->
                <div class="signup-footer">
                    Sudah punya akun? 
                    <!-- Link ke halaman login menggunakan route helper Laravel -->
                    <a href="{{ route('login') }}" class="signup-link">Masuk di sini</a>
                </div>
            </form>

            <!-- Elemen div untuk menampilkan notifikasi toast (pesan alert) -->
            <div id="toast" class="toast"></div>
        </div>
    </div>

    <!-- Memuat file JavaScript eksternal untuk fungsi form -->
    <script src="register.js"></script>
</body>
</html>
