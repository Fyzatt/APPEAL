<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('kategori')->insert([
            ['nama_kategori' => 'Alat Olahraga'],
            ['nama_kategori' => 'Alat Laboratorium'],
            ['nama_kategori' => 'Alat Multimedia'],
            ['nama_kategori' => 'Alat Seni & Kerajinan'],
            ['nama_kategori' => 'Alat Musik'],
        ]);
    }
}
