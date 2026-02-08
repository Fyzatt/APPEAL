# 📦 Pengembalian Feature - Data Storage Implementation

## Overview
When a peminjam returns borrowed alat, the return data is now automatically saved to:
1. **pengembalian** table - stores the return transaction
2. **detail_pengembalian** table - stores individual alat return records

---

## Database Schema

### Table: detail_pengembalian
```
Struktur sama dengan detail_peminjaman, dengan modifikasi:

Column              Type                Constraint
──────────────────────────────────────────────────
id_detail           BIGINT UNSIGNED     PRIMARY KEY
id_pengembalian     BIGINT UNSIGNED     FOREIGN KEY → pengembalian.id_pengembalian
id_alat             BIGINT UNSIGNED     FOREIGN KEY → alat.id_alat
qty                 INT UNSIGNED        Jumlah alat yang dikembalikan
created_at          TIMESTAMP           Waktu pembuatan record
updated_at          TIMESTAMP           Waktu update record terakhir
```

**Perbedaan dengan detail_peminjaman:**
- Menggunakan `id_pengembalian` (bukan `id_peminjaman`)
- Menyimpan qty alat yang dikembalikan dari setiap detail peminjaman

---

## Migration File

📄 File: `database/migrations/2026_02_02_000000_create_detail_pengembalian_table.php`

```php
Schema::create('detail_pengembalian', function (Blueprint $table) {
    $table->id('id_detail');
    
    $table->foreignId('id_pengembalian')
        ->constrained('pengembalian', 'id_pengembalian')
        ->cascadeOnDelete();
    
    $table->foreignId('id_alat')
        ->constrained('alat', 'id_alat')
        ->cascadeOnDelete();
    
    $table->unsignedInteger('qty')->default(1);
    
    $table->timestamps();
});
```

---

## Models

### DetailPengembalian Model
📄 File: `app/Models/DetailPengembalian.php`

```php
class DetailPengembalian extends Model
{
    protected $table = 'detail_pengembalian';
    protected $primaryKey = 'id_detail';
    
    protected $fillable = [
        'id_pengembalian',
        'id_alat',
        'qty',
    ];
    
    public function pengembalian()
    {
        return $this->belongsTo(Pengembalian::class, 'id_pengembalian', 'id_pengembalian');
    }
    
    public function alat()
    {
        return $this->belongsTo(Alat::class, 'id_alat', 'id_alat');
    }
}
```

### Pengembalian Model (Updated)
📄 File: `app/Models/Pengembalian.php`

**Relationship Added:**
```php
public function detail()
{
    return $this->hasMany(DetailPengembalian::class, 'id_pengembalian', 'id_pengembalian');
}
```

---

## Controller Logic

### PeminjamanPeminjamController::processPengembalian()

📄 File: `app/Http/Controllers/PeminjamanPeminjamController.php`

**Flow:**
```
1. Get peminjaman dengan detail alat yang sedang dipinjam
2. Create Pengembalian record
   - id_peminjaman
   - tanggal_pengembalian = now()
   - keterangan = optional catatan dari peminjam
   
3. Loop setiap detail peminjaman
   - Create DetailPengembalian untuk setiap alat
   - Simpan id_alat dan qty yang dikembalikan
   
4. Update peminjaman status → 'dikembalikan'

5. Log aktivitas untuk audit trail
```

**Code:**
```php
// Buat record pengembalian
$pengembalian = Pengembalian::create([
    'id_peminjaman' => $peminjaman->id_peminjaman,
    'tanggal_pengembalian' => now()->toDateString(),
    'keterangan' => $request->catatan,
]);

// Buat detail pengembalian untuk setiap alat
foreach ($peminjaman->alat as $detail) {
    DetailPengembalian::create([
        'id_pengembalian' => $pengembalian->id_pengembalian,
        'id_alat' => $detail->id_alat,
        'qty' => $detail->qty,
    ]);
}

// Update status
$peminjaman->update(['status' => 'dikembalikan']);
```

---

## Data Flow

```
┌─────────────────────────────────────────────────────┐
│ 1. Peminjam Klik "📦 Kembalikan Alat"              │
│    → Lihat form pengembalian (pengembalian-form)   │
└────────────────────┬────────────────────────────────┘
                     │
                     ↓
┌─────────────────────────────────────────────────────┐
│ 2. Peminjam Isi Catatan (Opsional)                 │
│    → Klik "Konfirmasi Pengembalian"                │
└────────────────────┬────────────────────────────────┘
                     │
                     ↓
┌─────────────────────────────────────────────────────┐
│ 3. processPengembalian() di Controller             │
│    - Validasi catatan                              │
│    - Create Pengembalian record                    │
│    - Create DetailPengembalian records             │
│    - Update status peminjaman                      │
└────────────────────┬────────────────────────────────┘
                     │
                     ↓
┌─────────────────────────────────────────────────────┐
│ 4. Data Tersimpan di Database                      │
│    - pengembalian table (1 record)                 │
│    - detail_pengembalian table (N records)         │
│    - peminjaman table (status updated)             │
└────────────────────┬────────────────────────────────┘
                     │
                     ↓
┌─────────────────────────────────────────────────────┐
│ 5. Success Message & Redirect                      │
│    → Kembali ke list peminjaman                    │
└─────────────────────────────────────────────────────┘
```

---

## Example Data

### Peminjaman #10 Pengembalian

**Table: pengembalian**
```
id_pengembalian | id_peminjaman | tanggal_pengembalian | keterangan         | created_at
────────────────────────────────────────────────────────────────────────────────────────
1               | 10            | 2026-02-02           | NULL or memo       | 2026-02-02 ...
```

**Table: detail_pengembalian**
```
id_detail | id_pengembalian | id_alat | qty | created_at
──────────────────────────────────────────────────────────
1         | 1               | 1       | 1   | 2026-02-02 ...
2         | 1               | 2       | 1   | 2026-02-02 ...
3         | 1               | 3       | 1   | 2026-02-02 ...
4         | 1               | 4       | 1   | 2026-02-02 ...
5         | 1               | 5       | 1   | 2026-02-02 ...
```

---

## Features

✅ **Automatic Data Capture**
- Tanggal pengembalian otomatis terisi dengan hari saat peminjam submit form
- Qty alat otomatis terambil dari detail peminjaman

✅ **Complete Audit Trail**
- Log aktivitas tersimpan setiap kali pengembalian
- Timezone support dengan Carbon

✅ **Data Integrity**
- Foreign key constraints menjaga data consistency
- CASCADE ON DELETE untuk cleanliness

✅ **Optional Notes**
- Peminjam bisa menambahkan catatan/keterangan pengembalian
- Disimpan di pengembalian.keterangan

---

## Related Files

- [Pengembalian Form](resources/views/peminjam/pengembalian-form.blade.php)
- [Controller Method](app/Http/Controllers/PeminjamanPeminjamController.php#processPengembalian)
- [Routes Config](routes/web.php)

---

## Testing

```bash
# Run migration
php artisan migrate

# Run seeder
php artisan db:seed --class=SimulasiPeminjamanSeeder

# Verify structure
php verify_pengembalian.php
```

**Expected Output:**
- Table detail_pengembalian created with 6 columns
- Relationships work correctly
- Foreign keys properly constrained
