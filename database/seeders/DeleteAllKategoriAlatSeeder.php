<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\Alat;
use App\Models\CartItem;
use Illuminate\Database\Seeder;

class DeleteAllKategoriAlatSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Disable foreign key checks
        \DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // Hapus cart items dulu
        CartItem::truncate();
        
        // Hapus semua alat
        Alat::truncate();
        
        // Hapus semua kategori
        Kategori::truncate();

        // Re-enable foreign key checks
        \DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        echo "✓ Semua kategori dan alat berhasil dihapus!\n";
    }
}
