<?php
// Check database struktur dan data
$config = require('config/database.php');
$mysql = $config['connections']['mysql'];

$conn = new mysqli($mysql['host'], $mysql['username'], $mysql['password'], $mysql['database']);

echo "=== CHECKING DATA ===\n\n";

// Check peminjaman table structure
echo "=== Peminjaman Table Structure ===\n";
$result = $conn->query("DESCRIBE peminjaman");
while($row = $result->fetch_assoc()) {
    echo $row['Field'] . " - " . $row['Type'] . " - " . ($row['Null'] == 'YES' ? 'NULLABLE' : 'NOT NULL') . "\n";
}

// Check existing data
echo "\n=== Peminjaman Data ===\n";
$result = $conn->query("SELECT * FROM peminjaman");
echo "Total rows: " . $result->num_rows . "\n";
while($row = $result->fetch_assoc()) {
    echo "ID: " . $row['id_peminjaman'] . ", User: " . $row['id_user'] . ", Status: " . $row['status'] . ", Email: " . $row['email'] . "\n";
}

// Check cart items
echo "\n=== Cart Items ===\n";
$result = $conn->query("SELECT * FROM cart_items");
echo "Total cart items: " . $result->num_rows . "\n";
while($row = $result->fetch_assoc()) {
    echo "User: " . $row['id_user'] . ", Alat: " . $row['id_alat'] . "\n";
}

// Check alat stock
echo "\n=== Alat Stock ===\n";
$result = $conn->query("SELECT id_alat, nama_alat, jumlah_stok FROM alat");
while($row = $result->fetch_assoc()) {
    echo "ID: " . $row['id_alat'] . ", Nama: " . $row['nama_alat'] . ", Stok: " . $row['jumlah_stok'] . "\n";
}

$conn->close();
?>
