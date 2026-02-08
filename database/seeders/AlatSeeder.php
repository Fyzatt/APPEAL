<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AlatSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $alat = [
            // Alat Olahraga
            ['id_kategori' => 1, 'nama_alat' => 'Bola Sepak', 'jumlah_stok' => 5, 'status' => 'tersedia'],
            ['id_kategori' => 1, 'nama_alat' => 'Bola Voli', 'jumlah_stok' => 3, 'status' => 'tersedia'],
            ['id_kategori' => 1, 'nama_alat' => 'Bola Basket', 'jumlah_stok' => 4, 'status' => 'tersedia'],
            ['id_kategori' => 1, 'nama_alat' => 'Raket Badminton', 'jumlah_stok' => 0, 'status' => 'dipinjam'],
            ['id_kategori' => 1, 'nama_alat' => 'Matras Yoga', 'jumlah_stok' => 6, 'status' => 'tersedia'],

            // Alat Laboratorium
            ['id_kategori' => 2, 'nama_alat' => 'Mikroskop', 'jumlah_stok' => 2, 'status' => 'tersedia'],
            ['id_kategori' => 2, 'nama_alat' => 'Bunsen Burner', 'jumlah_stok' => 4, 'status' => 'tersedia'],
            ['id_kategori' => 2, 'nama_alat' => 'Gelas Ukur', 'jumlah_stok' => 10, 'status' => 'tersedia'],
            ['id_kategori' => 2, 'nama_alat' => 'Tabung Reaksi Set', 'jumlah_stok' => 0, 'status' => 'dipinjam'],
            ['id_kategori' => 2, 'nama_alat' => 'Pipet Tetes', 'jumlah_stok' => 12, 'status' => 'tersedia'],

            // Alat Multimedia
            ['id_kategori' => 3, 'nama_alat' => 'Proyektor', 'jumlah_stok' => 2, 'status' => 'tersedia'],
            ['id_kategori' => 3, 'nama_alat' => 'Layar Proyeksi', 'jumlah_stok' => 1, 'status' => 'tersedia'],
            ['id_kategori' => 3, 'nama_alat' => 'Speaker', 'jumlah_stok' => 3, 'status' => 'tersedia'],
            ['id_kategori' => 3, 'nama_alat' => 'Kamera Digital', 'jumlah_stok' => 1, 'status' => 'tersedia'],
            ['id_kategori' => 3, 'nama_alat' => 'Microphone', 'jumlah_stok' => 0, 'status' => 'dipinjam'],

            // Alat Seni & Kerajinan
            ['id_kategori' => 4, 'nama_alat' => 'Cat Akrilik Set', 'jumlah_stok' => 5, 'status' => 'tersedia'],
            ['id_kategori' => 4, 'nama_alat' => 'Kanvas', 'jumlah_stok' => 8, 'status' => 'tersedia'],
            ['id_kategori' => 4, 'nama_alat' => 'Kuas Set', 'jumlah_stok' => 6, 'status' => 'tersedia'],
            ['id_kategori' => 4, 'nama_alat' => 'Clay Modeling Kit', 'jumlah_stok' => 4, 'status' => 'tersedia'],
            ['id_kategori' => 4, 'nama_alat' => 'Keramik Tools Set', 'jumlah_stok' => 0, 'status' => 'dipinjam'],

            // Alat Musik
            ['id_kategori' => 5, 'nama_alat' => 'Gitar Akustik', 'jumlah_stok' => 2, 'status' => 'tersedia'],
            ['id_kategori' => 5, 'nama_alat' => 'Keyboard', 'jumlah_stok' => 1, 'status' => 'tersedia'],
            ['id_kategori' => 5, 'nama_alat' => 'Drum Set', 'jumlah_stok' => 1, 'status' => 'tersedia'],
            ['id_kategori' => 5, 'nama_alat' => 'Biola', 'jumlah_stok' => 0, 'status' => 'dipinjam'],
            ['id_kategori' => 5, 'nama_alat' => 'Gitar Listrik', 'jumlah_stok' => 1, 'status' => 'tersedia'],
        ];

        DB::table('alat')->insert($alat);
    }
}
