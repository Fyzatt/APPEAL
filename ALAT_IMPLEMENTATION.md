# Panduan Implementasi Halaman Daftar Alat

## File yang Telah Dibuat/Dimodifikasi

### 1. Models
- **`app/Models/Kategori.php`** - Model untuk kategori alat
- **`app/Models/Alat.php`** - Model untuk alat

### 2. Controller
- **`app/Http/Controllers/AlatController.php`** - Controller untuk menangani logika halaman alat

### 3. Routes
- **`routes/web.php`** - Ditambahkan 2 route baru:
  - `/alat/kategori` - Halaman pilih kategori
  - `/alat/daftar/{id_kategori}` - Halaman daftar alat per kategori

### 4. Views
- **`resources/views/alat/kategori.blade.php`** - Halaman pilih kategori
- **`resources/views/alat/daftar.blade.php`** - Halaman daftar alat

### 5. Seeders
- **`database/seeders/KategoriSeeder.php`** - Seed 5 kategori alat
- **`database/seeders/AlatSeeder.php`** - Seed 25 alat contoh
- **`database/seeders/DatabaseSeeder.php`** - Updated untuk memanggil seeder baru

### 6. Migration
- **`database/migrations/2026_01_20_043738_create_alat_table.php`** - Removed field `kondisi`

## Fitur Utama

### Halaman Kategori (`/alat/kategori`)
- Menampilkan semua kategori alat dalam format card grid
- User dapat memilih kategori untuk melihat alat-alat di dalamnya

### Halaman Daftar Alat (`/alat/daftar/{id_kategori}`)
Menampilkan informasi berbeda tergantung role user:

**Admin:**
- ID Alat
- ID Kategori
- Nama Alat
- Jumlah Stok
- Status (tersedia/dipinjam)
- Tanggal Dibuat
- Tanggal Diperbarui

**Peminjam & Petugas:**
- Nama Alat
- Jumlah Stok
- Status (hanya ditampilkan jika alat habis terpinjam dengan label "Habis Dipinjam")

## Langkah Menjalankan

1. **Buat database baru atau kosongkan yang lama:**
   ```
   php artisan migrate:refresh
   ```

2. **Jalankan seeder:**
   ```
   php artisan db:seed
   ```

3. **Akses halaman:**
   - Login sebagai admin/peminjam/petugas
   - Klik menu "Daftar Alat" (perlu ditambahkan di dashboard)
   - Atau akses langsung: `http://localhost/peminjaman-alat/alat/kategori`

## Integrasi dengan Dashboard

Tambahkan link ke halaman alat di `resources/views/dashboard.blade.php`:
```blade
<a href="{{ route('alat.kategori') }}">Daftar Alat</a>
```

## Struktur Data Alat

```php
- id_alat (Primary Key)
- id_kategori (Foreign Key)
- nama_alat (String)
- jumlah_stok (Integer)
- status (Enum: tersedia/dipinjam)
- created_at
- updated_at
```

## Kategori Alat Default

1. Alat Olahraga
2. Alat Laboratorium
3. Alat Multimedia
4. Alat Seni & Kerajinan
5. Alat Musik

Setiap kategori sudah memiliki contoh alat untuk testing.
