<?php
// Test login dengan database langsung
$host = '127.0.0.1';
$db = 'db_peminjaman_alat';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    
    echo "\n=== Users di Database ===\n\n";
    
    $stmt = $pdo->query("SELECT id_user, name, username, email, role FROM users");
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (count($users) > 0) {
        foreach ($users as $u) {
            echo "ID: " . $u['id_user'] . "\n";
            echo "Nama: " . $u['name'] . "\n";
            echo "Username: " . $u['username'] . "\n";
            echo "Email: " . $u['email'] . "\n";
            echo "Role: " . $u['role'] . "\n";
            echo "---\n";
        }
    } else {
        echo "Tidak ada user di database\n";
    }
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
