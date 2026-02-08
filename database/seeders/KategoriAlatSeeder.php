<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\Alat;
use Illuminate\Database\Seeder;

class KategoriAlatSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Kategori 1: Alat Olahraga
        $k1 = Kategori::create(['nama_kategori' => 'Alat Olahraga']);
        Alat::create([
            'id_kategori' => $k1->id_kategori,
            'nama_alat' => 'Bola Voli',
            'jumlah_stok' => 5,
            'status' => 'tersedia'
        ]);
        Alat::create([
            'id_kategori' => $k1->id_kategori,
            'nama_alat' => 'Raket Badminton',
            'jumlah_stok' => 10,
            'status' => 'tersedia'
        ]);
        Alat::create([
            'id_kategori' => $k1->id_kategori,
            'nama_alat' => 'Matras Yoga',
            'jumlah_stok' => 8,
            'status' => 'tersedia'
        ]);
        Alat::create([
            'id_kategori' => $k1->id_kategori,
            'nama_alat' => 'Barbel 10kg',
            'jumlah_stok' => 3,
            'status' => 'tersedia'
        ]);

        // Kategori 2: Alat Musik
        $k2 = Kategori::create(['nama_kategori' => 'Alat Musik']);
        Alat::create([
            'id_kategori' => $k2->id_kategori,
            'nama_alat' => 'Gitar Akustik',
            'jumlah_stok' => 4,
            'status' => 'tersedia'
        ]);
        Alat::create([
            'id_kategori' => $k2->id_kategori,
            'nama_alat' => 'Keyboard 61 Key',
            'jumlah_stok' => 2,
            'status' => 'tersedia'
        ]);
        Alat::create([
            'id_kategori' => $k2->id_kategori,
            'nama_alat' => 'Drum Set',
            'jumlah_stok' => 1,
            'status' => 'tersedia'
        ]);
        Alat::create([
            'id_kategori' => $k2->id_kategori,
            'nama_alat' => 'Mikrofon Studio',
            'jumlah_stok' => 0,
            'status' => 'tidak_tersedia'
        ]);

        // Kategori 3: Alat Kantor
        $k3 = Kategori::create(['nama_kategori' => 'Alat Kantor']);
        Alat::create([
            'id_kategori' => $k3->id_kategori,
            'nama_alat' => 'Printer Laser',
            'jumlah_stok' => 2,
            'status' => 'tersedia'
        ]);
        Alat::create([
            'id_kategori' => $k3->id_kategori,
            'nama_alat' => 'Proyektor',
            'jumlah_stok' => 3,
            'status' => 'tersedia'
        ]);
        Alat::create([
            'id_kategori' => $k3->id_kategori,
            'nama_alat' => 'Whiteboard',
            'jumlah_stok' => 6,
            'status' => 'tersedia'
        ]);
        Alat::create([
            'id_kategori' => $k3->id_kategori,
            'nama_alat' => 'Scanner Dokumen',
            'jumlah_stok' => 1,
            'status' => 'tersedia'
        ]);

        echo "Data kategori dan alat berhasil ditambahkan!\n";
    }
}
