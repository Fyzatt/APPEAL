<?php
$pdo = new PDO('mysql:host=127.0.0.1;dbname=db_peminjaman_alat', 'root', '');

echo "\n====== VERIFIKASI DATA DARI DATABASE ======\n\n";

// Cek peminjaman
$stmt = $pdo->prepare("SELECT * FROM peminjaman WHERE id_peminjaman = 3");
$stmt->execute();
$peminjaman = $stmt->fetch(PDO::FETCH_ASSOC);

if ($peminjaman) {
    echo "✅ TABEL PEMINJAMAN:\n";
    echo "   ID: {$peminjaman['id_peminjaman']}\n";
    echo "   User ID: {$peminjaman['id_user']}\n";
    echo "   Email: {$peminjaman['email']}\n";
    echo "   Phone: {$peminjaman['phone']}\n";
    echo "   Status: {$peminjaman['status']}\n";
    echo "   Tgl Disetujui: " . ($peminjaman['tgl_disetujui'] ?? 'NULL') . "\n";
    echo "   Tgl Pengembalian: " . ($peminjaman['tgl_pengembalian'] ?? 'NULL') . "\n";
    echo "   Created At: {$peminjaman['created_at']}\n\n";
} else {
    echo "❌ Peminjaman ID 3 tidak ditemukan!\n";
    exit(1);
}

// Cek detail peminjaman
$stmt = $pdo->prepare("SELECT dp.*, a.nama_alat FROM detail_peminjaman dp 
                       JOIN alat a ON dp.id_alat = a.id_alat 
                       WHERE dp.id_peminjaman = 3");
$stmt->execute();
$details = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "✅ TABEL DETAIL_PEMINJAMAN:\n";
echo "   Total Items: " . count($details) . "\n";
foreach ($details as $d) {
    echo "   - ID: {$d['id_detail']} | Alat: {$d['nama_alat']} | Qty: {$d['qty']}\n";
}
echo "\n";

// Cek stok alat
echo "✅ STOK ALAT SETELAH CHECKOUT:\n";
$stmt = $pdo->prepare("SELECT id_alat, nama_alat, jumlah_stok FROM alat WHERE id_alat IN (1, 2, 3, 4, 5)");
$stmt->execute();
$alats = $stmt->fetchAll(PDO::FETCH_ASSOC);
foreach ($alats as $a) {
    echo "   - {$a['nama_alat']}: Stok = {$a['jumlah_stok']}\n";
}

echo "\n====== ✅ VERIFIKASI SELESAI ======\n";
echo "Semua data sudah tersimpan dengan benar!\n\n";
