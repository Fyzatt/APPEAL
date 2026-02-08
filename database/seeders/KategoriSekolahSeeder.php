<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\Alat;
use Illuminate\Database\Seeder;

class KategoriSekolahSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Kategori 1: Alat Olahraga
        $k1 = Kategori::create(['nama_kategori' => 'Alat Olahraga']);
        Alat::create(['id_kategori' => $k1->id_kategori, 'nama_alat' => 'Bola Voli', 'jumlah_stok' => 5, 'status' => 'tersedia']);
        Alat::create(['id_kategori' => $k1->id_kategori, 'nama_alat' => 'Bola Basket', 'jumlah_stok' => 4, 'status' => 'tersedia']);
        Alat::create(['id_kategori' => $k1->id_kategori, 'nama_alat' => 'Raket Badminton', 'jumlah_stok' => 10, 'status' => 'tersedia']);
        Alat::create(['id_kategori' => $k1->id_kategori, 'nama_alat' => 'Kok Badminton', 'jumlah_stok' => 20, 'status' => 'tersedia']);
        Alat::create(['id_kategori' => $k1->id_kategori, 'nama_alat' => 'Matras Senam', 'jumlah_stok' => 8, 'status' => 'tersedia']);
        Alat::create(['id_kategori' => $k1->id_kategori, 'nama_alat' => 'Cone Traffic', 'jumlah_stok' => 15, 'status' => 'tersedia']);

        // Kategori 2: Alat Laboratorium
        $k2 = Kategori::create(['nama_kategori' => 'Alat Laboratorium']);
        Alat::create(['id_kategori' => $k2->id_kategori, 'nama_alat' => 'Mikroskop Biologi', 'jumlah_stok' => 3, 'status' => 'tersedia']);
        Alat::create(['id_kategori' => $k2->id_kategori, 'nama_alat' => 'Gelas Ukur 250ml', 'jumlah_stok' => 10, 'status' => 'tersedia']);
        Alat::create(['id_kategori' => $k2->id_kategori, 'nama_alat' => 'Erlenmeyer 500ml', 'jumlah_stok' => 12, 'status' => 'tersedia']);
        Alat::create(['id_kategori' => $k2->id_kategori, 'nama_alat' => 'Bunsen Burner', 'jumlah_stok' => 5, 'status' => 'tersedia']);
        Alat::create(['id_kategori' => $k2->id_kategori, 'nama_alat' => 'Pipet Tetes', 'jumlah_stok' => 20, 'status' => 'tersedia']);
        Alat::create(['id_kategori' => $k2->id_kategori, 'nama_alat' => 'Timbangan Digital', 'jumlah_stok' => 2, 'status' => 'tersedia']);

        // Kategori 3: Alat Multimedia
        $k3 = Kategori::create(['nama_kategori' => 'Alat Multimedia']);
        Alat::create(['id_kategori' => $k3->id_kategori, 'nama_alat' => 'Proyektor HD', 'jumlah_stok' => 3, 'status' => 'tersedia']);
        Alat::create(['id_kategori' => $k3->id_kategori, 'nama_alat' => 'Layar Proyektor', 'jumlah_stok' => 2, 'status' => 'tersedia']);
        Alat::create(['id_kategori' => $k3->id_kategori, 'nama_alat' => 'Speaker Aktif', 'jumlah_stok' => 4, 'status' => 'tersedia']);
        Alat::create(['id_kategori' => $k3->id_kategori, 'nama_alat' => 'Kabel HDMI', 'jumlah_stok' => 8, 'status' => 'tersedia']);
        Alat::create(['id_kategori' => $k3->id_kategori, 'nama_alat' => 'Laptop Pembelajaran', 'jumlah_stok' => 5, 'status' => 'tersedia']);
        Alat::create(['id_kategori' => $k3->id_kategori, 'nama_alat' => 'Server Digital', 'jumlah_stok' => 1, 'status' => 'tersedia']);

        // Kategori 4: Alat Seni & Kerajinan
        $k4 = Kategori::create(['nama_kategori' => 'Alat Seni & Kerajinan']);
        Alat::create(['id_kategori' => $k4->id_kategori, 'nama_alat' => 'Cat Akrilik Set', 'jumlah_stok' => 6, 'status' => 'tersedia']);
        Alat::create(['id_kategori' => $k4->id_kategori, 'nama_alat' => 'Kuas Lukis', 'jumlah_stok' => 15, 'status' => 'tersedia']);
        Alat::create(['id_kategori' => $k4->id_kategori, 'nama_alat' => 'Kanvas Putih', 'jumlah_stok' => 10, 'status' => 'tersedia']);
        Alat::create(['id_kategori' => $k4->id_kategori, 'nama_alat' => 'Lilin Mainan', 'jumlah_stok' => 20, 'status' => 'tersedia']);
        Alat::create(['id_kategori' => $k4->id_kategori, 'nama_alat' => 'Gunting Kerajinan', 'jumlah_stok' => 12, 'status' => 'tersedia']);
        Alat::create(['id_kategori' => $k4->id_kategori, 'nama_alat' => 'Kertas Warna', 'jumlah_stok' => 30, 'status' => 'tersedia']);

        // Kategori 5: Alat Musik
        $k5 = Kategori::create(['nama_kategori' => 'Alat Musik']);
        Alat::create(['id_kategori' => $k5->id_kategori, 'nama_alat' => 'Gitar Akustik', 'jumlah_stok' => 4, 'status' => 'tersedia']);
        Alat::create(['id_kategori' => $k5->id_kategori, 'nama_alat' => 'Keyboard 61 Key', 'jumlah_stok' => 2, 'status' => 'tersedia']);
        Alat::create(['id_kategori' => $k5->id_kategori, 'nama_alat' => 'Drum Set Akustik', 'jumlah_stok' => 1, 'status' => 'tersedia']);
        Alat::create(['id_kategori' => $k5->id_kategori, 'nama_alat' => 'Biola', 'jumlah_stok' => 2, 'status' => 'tersedia']);
        Alat::create(['id_kategori' => $k5->id_kategori, 'nama_alat' => 'Recorder', 'jumlah_stok' => 8, 'status' => 'tersedia']);
        Alat::create(['id_kategori' => $k5->id_kategori, 'nama_alat' => 'Metronome Digital', 'jumlah_stok' => 3, 'status' => 'tersedia']);

        echo "✓ Kategori dan alat sekolah berhasil ditambahkan!\n";
        echo "  - Alat Olahraga (6 alat)\n";
        echo "  - Alat Laboratorium (6 alat)\n";
        echo "  - Alat Multimedia (6 alat)\n";
        echo "  - Alat Seni & Kerajinan (6 alat)\n";
        echo "  - Alat Musik (6 alat)\n";
    }
}
