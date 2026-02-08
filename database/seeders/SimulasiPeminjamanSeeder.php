<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Alat;
use App\Models\CartItem;
use App\Models\Peminjaman;
use App\Models\DetailPeminjaman;

class SimulasiPeminjamanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        echo "\n====== SIMULASI PEMINJAMAN ALAT ======\n\n";

        // 1. Buat/cari user peminjam
        echo "1️⃣  Membuat User Peminjam...\n";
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

        // 2. Ambil 5 alat
        echo "2️⃣  Mengambil 5 Alat dari Database...\n";
        $alat = Alat::limit(5)->get();

        if ($alat->count() < 5) {
            echo "   ❌ ERROR: Hanya ada {$alat->count()} alat, perlu minimal 5!\n";
            return;
        }

        echo "   ✅ Alat yang akan dipinjam:\n";
        $alatIds = [];
        foreach ($alat as $index => $a) {
            echo "      " . ($index + 1) . ". {$a->nama_alat} (ID: {$a->id_alat}, Stok: {$a->jumlah_stok})\n";
            $alatIds[] = $a->id_alat;
        }
        echo "\n";

        // 3. Kosongkan data lama untuk user ini
        echo "3️⃣  Membersihkan Data Lama...\n";
        $oldCart = CartItem::where('id_user', $user->id_user)->delete();
        echo "   ✅ Dihapus {$oldCart} item dari cart\n";
        $oldPeminjaman = Peminjaman::where('id_user', $user->id_user)->delete();
        echo "   ✅ Dihapus {$oldPeminjaman} peminjaman lama\n\n";

        // 4. Buat Peminjaman
        echo "4️⃣  Membuat Peminjaman (Status: PENDING)...\n";
        $peminjaman = Peminjaman::create([
            'id_user' => $user->id_user,
            'id_petugas' => null,
            'tgl_disetujui' => null,
            'tgl_pengembalian' => null,
            'status' => 'pending',
            'email' => $user->email,
            'phone' => '081234567890',
        ]);
        echo "   ✅ Peminjaman ID: #{$peminjaman->id_peminjaman}\n\n";

        // 5. Buat Detail Peminjaman & kurangi stok
        echo "5️⃣  Membuat Detail Peminjaman (5 alat)...\n";
        foreach ($alatIds as $index => $alatId) {
            $detail = DetailPeminjaman::create([
                'id_peminjaman' => $peminjaman->id_peminjaman,
                'id_alat' => $alatId,
                'qty' => 1,
            ]);

            // Kurangi stok
            $alatItem = Alat::find($alatId);
            $alatItem->decrement('jumlah_stok', 1);

            echo "   ✅ Detail #{$detail->id_detail} - Alat: {$alatItem->nama_alat} (Stok sisa: {$alatItem->jumlah_stok})\n";
        }
        echo "\n";

        // 6. Verifikasi
        echo "6️⃣  Verifikasi Data di Database...\n";
        $peminjamanCheck = Peminjaman::with('alat.alat', 'user')->find($peminjaman->id_peminjaman);
        $detailCount = DetailPeminjaman::where('id_peminjaman', $peminjaman->id_peminjaman)->count();

        echo "   📋 Tabel PEMINJAMAN:\n";
        echo "      ID: {$peminjamanCheck->id_peminjaman}\n";
        echo "      User: {$peminjamanCheck->user->name}\n";
        echo "      Status: {$peminjamanCheck->status}\n";
        echo "      Tgl Disetujui: " . ($peminjamanCheck->tgl_disetujui ?? 'NULL') . "\n";
        echo "      Tgl Pengembalian: " . ($peminjamanCheck->tgl_pengembalian ?? 'NULL') . "\n\n";

        echo "   📦 Tabel DETAIL_PEMINJAMAN:\n";
        foreach ($peminjamanCheck->alat as $index => $detail) {
            echo "      " . ($index + 1) . ". ID: {$detail->id_detail} | Alat: {$detail->alat->nama_alat} | Qty: {$detail->qty}\n";
        }
        echo "\n";

        // Summary
        echo "====== ✅ HASIL SIMULASI ======\n";
        echo "👤 User Peminjam: {$user->name}\n";
        echo "📋 Peminjaman ID: #{$peminjaman->id_peminjaman}\n";
        echo "📦 Total Alat: {$detailCount} item\n";
        echo "⏳ Status: PENDING (menunggu persetujuan petugas)\n";
        echo "\n";
        echo "🔐 Akun Login untuk Testing:\n";
        echo "   Username: peminjam_test\n";
        echo "   Password: password123\n";
        echo "\n";
        echo "📌 Testing Halaman:\n";
        echo "   1. Login dengan akun di atas\n";
        echo "   2. Klik 'Riwayat Peminjaman' di navbar\n";
        echo "   3. Anda akan melihat peminjaman #{$peminjaman->id_peminjaman}\n";
        echo "   4. Klik 'Lihat Detail' untuk melihat alat yang dipinjam\n";
        echo "\n";
    }
}
