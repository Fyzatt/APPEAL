<?php
require 'vendor/autoload.php';

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Http\Kernel::class);
$request = \Illuminate\Http\Request::capture();
$kernel->bootstrap();

use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Models\DetailPengembalian;
use Illuminate\Support\Facades\DB;

echo "\n===== 📊 VERIFIKASI TABLE DETAIL_PENGEMBALIAN =====\n\n";

// Check table structure
echo "1️⃣  Struktur Table detail_pengembalian:\n";
$columns = DB::select("DESCRIBE detail_pengembalian");
foreach ($columns as $col) {
    echo "   - {$col->Field} ({$col->Type}) - Key: {$col->Key}\n";
}

// Check sample data
echo "\n2️⃣  Sample Data di Database:\n";
echo "   Total Peminjaman: " . Peminjaman::count() . "\n";
echo "   Total Pengembalian: " . Pengembalian::count() . "\n";
echo "   Total Detail Pengembalian: " . DetailPengembalian::count() . "\n";

// Try to create test data
echo "\n3️⃣  Testing Relationship Models:\n";
try {
    // Get a peminjaman with status 'dipinjam'
    $peminjamanDipinjam = Peminjaman::where('status', 'dipinjam')->first();
    
    if ($peminjamanDipinjam) {
        echo "   ✅ Found peminjaman with status 'dipinjam': ID #" . $peminjamanDipinjam->id_peminjaman . "\n";
        echo "   - User: " . $peminjamanDipinjam->user->name . "\n";
        echo "   - Alat: " . $peminjamanDipinjam->alat->count() . " items\n";
    } else {
        echo "   ⚠️  No peminjaman found with status 'dipinjam'\n";
    }
} catch (\Exception $e) {
    echo "   ❌ Error: " . $e->getMessage() . "\n";
}

echo "\n===== ✅ VERIFIKASI SELESAI =====\n";
?>
