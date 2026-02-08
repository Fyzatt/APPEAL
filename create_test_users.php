<?php
// Buat test users dengan role berbeda menggunakan PDO
$host = '127.0.0.1';
$db = 'db_peminjaman_alat';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    
    echo "\n=== Membuat Test Users Dengan Role Berbeda ===\n\n";
    
    // Delete existing test users
    $pdo->query("DELETE FROM users WHERE username IN ('admin_test', 'petugas_test', 'peminjam_test')");
    
    // Hash password menggunakan bcrypt
    $password = password_hash('password123', PASSWORD_BCRYPT);
    
    // Buat Admin
    $pdo->prepare(
        "INSERT INTO users (name, username, email, password, role, created_at, updated_at) 
         VALUES (?, ?, ?, ?, ?, NOW(), NOW())"
    )->execute(['Admin Test', 'admin_test', 'admin@test.com', $password, 'admin']);
    
    // Buat Petugas
    $pdo->prepare(
        "INSERT INTO users (name, username, email, password, role, created_at, updated_at) 
         VALUES (?, ?, ?, ?, ?, NOW(), NOW())"
    )->execute(['Petugas Test', 'petugas_test', 'petugas@test.com', $password, 'petugas']);
    
    // Buat Peminjam
    $pdo->prepare(
        "INSERT INTO users (name, username, email, password, role, created_at, updated_at) 
         VALUES (?, ?, ?, ?, ?, NOW(), NOW())"
    )->execute(['Peminjam Test', 'peminjam_test', 'peminjam@test.com', $password, 'peminjam']);
    
    echo "✓ Test users berhasil dibuat!\n\n";
    echo "=== Test Accounts ===\n\n";
    
    echo "1. ADMIN ACCOUNT:\n";
    echo "   Username: admin_test\n";
    echo "   Password: password123\n";
    echo "   Role: admin\n";
    echo "   Dashboard: 4 stat cards + Aktivitas Terbaru\n\n";
    
    echo "2. PETUGAS ACCOUNT:\n";
    echo "   Username: petugas_test\n";
    echo "   Password: password123\n";
    echo "   Role: petugas\n";
    echo "   Dashboard: 4 stat cards + Aktivitas Terbaru\n\n";
    
    echo "3. PEMINJAM ACCOUNT:\n";
    echo "   Username: peminjam_test\n";
    echo "   Password: password123\n";
    echo "   Role: peminjam\n";
    echo "   Dashboard: 2 stat cards SAJA (Total Alat + Peminjaman Aktif)\n\n";
    
    echo "=== Cara Testing ===\n\n";
    echo "1. Login dengan admin_test atau petugas_test\n";
    echo "   → Dashboard: 4 stat cards + Aktivitas section\n\n";
    echo "2. Login dengan peminjam_test\n";
    echo "   → Dashboard: 2 stat cards SAJA + Info message\n\n";
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
