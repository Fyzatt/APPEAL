<?php
$conn = new mysqli('localhost', 'root', '', 'db_peminjaman_alat');
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

echo "=== Data di table pengembalian ===\n";
$result = $conn->query('SELECT id_pengembalian, terlambat, denda FROM pengembalian');
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "ID: " . $row['id_pengembalian'] . ", Terlambat: " . var_export($row['terlambat'], true) . ", Denda: " . var_export($row['denda'], true) . "\n";
    }
} else {
    echo "Tidak ada data\n";
}

echo "\n=== Schema pengembalian table ===\n";
$schema = $conn->query('DESCRIBE pengembalian');
while($row = $schema->fetch_assoc()) {
    echo $row['Field'] . " -> " . $row['Type'] . "\n";
}

$conn->close();
?>
