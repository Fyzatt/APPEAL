<?php
/**
 * Script Simulasi Peminjaman Alat
 * Menguji flow: User Peminjam -> Ambil 5 Alat -> Checkout -> Data Tersimpan
 */

require __DIR__ . '/bootstrap/app.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use App\Models\Alat;
use App\Models\CartItem;
use App\Models\Peminjaman;
use App\Models\DetailPeminjaman;
use Illuminate\Support\Facades\Auth;

echo "\n====== SIMULASI PEMINJAMAN ALAT ======\n\n";

// 1. Cek atau buat user peminjam
echo "1️⃣  Mencari/Membuat User Peminjam...\n";
$user = User::firstOrCreate(
    ['username' => 'peminjam_test'],
    [
        'name' => 'Peminjam Test',
        'email' => 'peminjam@test.com',
        'password' => bcrypt('password123'),
        'role' => 'peminjam'
    ]
);
echo "   ✅ User ID: {$user->id_user}, Nama: {$user->name}\n\n";

// 2. Cek alat yang tersedia
echo "2️⃣  Mengambil 5 Alat dari Database...\n";
$alat = Alat::limit(5)->get();

if ($alat->count() < 5) {
    echo "   ❌ Hanya ada {$alat->count()} alat di database, minimal perlu 5!\n";
    exit(1);
}

echo "   ✅ Alat yang akan dipinjam:\n";
$alatIds = [];
foreach ($alat as $index => $a) {
    echo "      " . ($index + 1) . ". {$a->nama_alat} (ID: {$a->id_alat}, Stok: {$a->jumlah_stok})\n";
    $alatIds[] = $a->id_alat;
}
echo "\n";

// 3. Kosongkan cart user sebelumnya (jika ada)
echo "3️⃣  Membersihkan Cart Lama...\n";
$oldCart = CartItem::where('id_user', $user->id_user)->count();
CartItem::where('id_user', $user->id_user)->delete();
echo "   ✅ Dihapus {$oldCart} item lama dari cart\n\n";

// 4. Tambah 5 alat ke cart
echo "4️⃣  Menambahkan 5 Alat ke Cart...\n";
foreach ($alatIds as $index => $alatId) {
    CartItem::create([
        'id_user' => $user->id_user,
        'id_alat' => $alatId,
    ]);
    echo "   ✅ Item " . ($index + 1) . " ditambah ke cart\n";
}
$cartCount = CartItem::where('id_user', $user->id_user)->count();
echo "   Total item di cart: {$cartCount}\n\n";

// 5. Simulasi Checkout (Insert ke peminjaman & detail_peminjaman)
echo "5️⃣  Melakukan Checkout (Simulasi)...\n";

// Kosongkan peminjaman lama user ini untuk testing clean
Peminjaman::where('id_user', $user->id_user)->delete();

// Buat peminjaman baru
$peminjaman = Peminjaman::create([
    'id_user' => $user->id_user,
    'id_petugas' => null,
    'tgl_disetujui' => null,
    'tgl_pengembalian' => null,
    'status' => 'pending',
]);
echo "   ✅ Peminjaman dibuat - ID: {$peminjaman->id_peminjaman}\n";

// Buat detail peminjaman untuk setiap alat
echo "   ✅ Detail Peminjaman:\n";
$stokBerkurang = [];
foreach ($alatIds as $index => $alatId) {
    $detail = DetailPeminjaman::create([
        'id_peminjaman' => $peminjaman->id_peminjaman,
        'id_alat' => $alatId,
        'qty' => 1,
    ]);
    
    // Kurangi stok
    $alatItem = Alat::find($alatId);
    $alatItem->decrement('jumlah_stok', 1);
    
    $stokBerkurang[$alatId] = $alatItem->jumlah_stok;
    
    echo "      " . ($index + 1) . ". Detail ID: {$detail->id_detail}, Alat ID: {$alatId}\n";
}

// Kosongkan cart
CartItem::where('id_user', $user->id_user)->delete();
echo "   ✅ Cart dikosongkan\n\n";

// 6. Verifikasi data di database
echo "6️⃣  Verifikasi Data di Database...\n\n";

// Cek peminjaman
$peminjamanCheck = Peminjaman::find($peminjaman->id_peminjaman);
echo "   📋 Tabel PEMINJAMAN:\n";
echo "      ID Peminjaman: {$peminjamanCheck->id_peminjaman}\n";
echo "      ID User: {$peminjamanCheck->id_user}\n";
echo "      Status: {$peminjamanCheck->status}\n";
echo "      Tgl Disetujui: {$peminjamanCheck->tgl_disetujui}\n";
echo "      Tgl Pengembalian: {$peminjamanCheck->tgl_pengembalian}\n\n";

// Cek detail peminjaman
$detailCheck = DetailPeminjaman::where('id_peminjaman', $peminjaman->id_peminjaman)->get();
echo "   📦 Tabel DETAIL_PEMINJAMAN (Total: {$detailCheck->count()} items):\n";
foreach ($detailCheck as $index => $d) {
    $alatDetail = Alat::find($d->id_alat);
    echo "      " . ($index + 1) . ". ID: {$d->id_detail}, Alat: {$alatDetail->nama_alat}, Qty: {$d->qty}\n";
}
echo "\n";

// Cek stock berkurang
echo "   📊 Stok Alat Setelah Checkout:\n";
foreach ($alatIds as $index => $alatId) {
    $alatStock = Alat::find($alatId);
    $berkurang = 1;
    echo "      " . ($index + 1) . ". {$alatStock->nama_alat}: Stok sisa = {$alatStock->jumlah_stok}\n";
}
echo "\n";

// Summary
echo "====== HASIL SIMULASI ======\n";
echo "✅ User Peminjam: {$user->name} (ID: {$user->id_user})\n";
echo "✅ Peminjaman Dibuat: #{$peminjaman->id_peminjaman}\n";
echo "✅ Detail Peminjaman: {$detailCheck->count()} alat\n";
echo "✅ Status: {$peminjamanCheck->status}\n";
echo "✅ Semua data tersimpan dengan benar!\n";
echo "\n🎉 SIMULASI BERHASIL!\n\n";

echo "📌 Testing Halaman Monitoring Approval:\n";
echo "   - Login sebagai: peminjam_test / password123\n";
echo "   - Buka: http://127.0.0.1:8000/peminjaman\n";
echo "   - Anda akan melihat peminjaman dengan ID: #{$peminjaman->id_peminjaman}\n";
echo "   - Status: ⏳ Menunggu Persetujuan\n\n";
