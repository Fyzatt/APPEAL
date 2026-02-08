# 📋 APPROVAL FLOW - TESTING GUIDE

## ✅ Implementasi Selesai

Sistem Approval Flow untuk Petugas telah selesai diimplementasikan dengan fitur-fitur berikut:

### 1. **Controller Logic (PeminjamanController)**
- ✅ `indexPetugas()`: Mengambil 3 dataset (pending, dipinjam, ditolak)
- ✅ `formApproval($id)`: Menampilkan form approval dengan data peminjaman
- ✅ `setujuiPeminjaman()`: Persetujuan dengan input tanggal
- ✅ `tolakPeminjaman()`: Penolakan dan restorasi stok

### 2. **Views**
- ✅ `petugas/dashboard.blade.php`: Dashboard dengan 3 section
  - Peminjaman Menunggu Persetujuan (pending)
  - Peminjaman yang Disetujui (dipinjam)
  - Peminjaman yang Ditolak (ditolak)
- ✅ `petugas/approval-form.blade.php`: Form approval dengan validasi tanggal

### 3. **Routes**
- ✅ `GET  /petugas/dashboard` → indexPetugas
- ✅ `GET  /petugas/peminjaman/{id}/approval` → formApproval
- ✅ `POST /petugas/peminjaman/{id}/setujui` → setujuiPeminjaman
- ✅ `POST /petugas/peminjaman/{id}/tolak` → tolakPeminjaman

---

## 🧪 TESTING SCENARIO

### Test Data
- **Peminjaman ID**: #7
- **Peminjam**: Peminjam Test (peminjam_test / password123)
- **Status**: PENDING
- **Alat yang diminta**: 5 item (Bola Sepak, Bola Voli, Bola Basket, Raket Badminton, Matras Yoga)

### Flow Testing

#### **Step 1: Petugas Login**
1. Go to: http://localhost/peminjaman-alat/login
2. Login dengan akun petugas:
   - Username: `petugas` 
   - Password: `password123`
   (Atau gunakan akun petugas yang ada)

#### **Step 2: View Pending Peminjaman**
1. Navigate to: /petugas/dashboard
2. Lihat section "📋 Peminjaman Menunggu Persetujuan"
3. Verify data:
   - ID Peminjaman: #7
   - Nama Peminjam: Peminjam Test
   - Email: (dari database)
   - No. Telepon: (dari database)
   - Tanggal Permintaan: (waktu dibuat)

#### **Step 3: Approval Process**
1. Klik tombol "Persetujui" di row peminjaman #7
2. Di form approval, verify:
   - Nama Peminjam: Peminjam Test
   - Email: (sesuai dari database)
   - Phone: (sesuai dari database)
   - Daftar Alat dengan kategori dan quantity
3. Input dates:
   - Tgl Disetujui: [hari ini]
   - Tgl Pengembalian: [hari ini + 3 hari]
4. Klik "✅ Setujui Peminjaman"
5. Verify:
   - Redirect ke /petugas/dashboard
   - Success message: "✅ Peminjaman telah disetujui!"
   - Peminjaman #7 sekarang di section "✅ Peminjaman yang Disetujui"
   - Status berubah dari "pending" → "dipinjam"
   - Field `id_petugas`, `tgl_disetujui`, `tgl_pengembalian` terisi

#### **Step 4: Peminjam Check Status**
1. Login sebagai Peminjam Test (peminjam_test / password123)
2. Go to: /peminjaman
3. Verify peminjaman #7 menampilkan:
   - Status: "dipinjam" (bukan "pending")
   - Detail alat yang dipinjam
   - Tanggal pengembalian yang ditetapkan petugas

#### **Step 5: Rejection Process (Optional)**
1. Buat peminjaman baru dengan seeder (atau manual checkout)
2. Go to: /petugas/dashboard
3. Klik "Persetujui" untuk peminjaman yang baru
4. Di form, klik "❌ Tolak"
5. Confirm di modal
6. Verify:
   - Peminjaman status berubah ke "ditolak"
   - Muncul di section "❌ Peminjaman yang Ditolak"
   - Stok alat di-restore (increment)

---

## 📊 Database Verification

### Peminjaman Table
```
SELECT id_peminjaman, id_user, id_petugas, status, email, phone, 
       tgl_disetujui, tgl_pengembalian, created_at, updated_at
FROM peminjaman
WHERE id_peminjaman = 7;
```

Expected:
- status: 'dipinjam' (after approval)
- id_petugas: (id petugas yang approve)
- tgl_disetujui: (tanggal approval)
- tgl_pengembalian: (tanggal rencana pengembalian)

### Detail Peminjaman Table
```
SELECT id_detail, id_peminjaman, id_alat, qty
FROM detail_peminjaman
WHERE id_peminjaman = 7;
```

Expected: 5 rows dengan qty=1 masing-masing

### Alat Table (Stock Verification)
```
SELECT id_alat, nama_alat, jumlah_stok
FROM alat
WHERE id_alat IN (1,2,3,4,5);
```

Expected: Stok berkurang sesuai peminjaman

---

## 🐛 Troubleshooting

### Issue: Form tidak muncul
- Check: Route `petugas.peminjaman.form-approval` registered
- Check: PeminjamanController::formApproval() exists
- Check: Peminjaman dengan status 'pending' exists di database

### Issue: Data tidak update
- Check: setujuiPeminjaman() method validation rules
- Check: Dates format: Y-m-d
- Check: tgl_pengembalian > tgl_disetujui

### Issue: Stok tidak restore saat ditolak
- Check: tolakPeminjaman() includes stok increment
- Check: DetailPeminjaman relationship correct

### Issue: Dashboard tidak menampilkan data
- Check: Variable `$peminjamanPending`, `$peminjamanDipinjam`, `$peminjamanDitolak`
- Check: eager loading: `with(['user', 'alat.alat'])`

---

## ✨ Features

### Fitur Approval Form
- ✅ Informasi peminjam (nama, email, phone, ID)
- ✅ Daftar alat dengan kategori
- ✅ Input tanggal persetujuan (default: hari ini)
- ✅ Input tanggal pengembalian (default: +3 hari)
- ✅ Client-side validation (tgl_pengembalian > tgl_disetujui)
- ✅ Server-side validation (Y-m-d format)
- ✅ Modal confirmation untuk reject
- ✅ Success/error messages

### Dashboard Sections
1. **Pending**: Table dengan kolom ID, Peminjam, Email, Phone, Tanggal Permintaan, Aksi
2. **Dipinjam**: Table dengan alat yang sedang dipinjam, tanggal disetujui, tanggal pengembalian
3. **Ditolak**: Table dengan riwayat penolakan

---

## 📌 Next Steps

### Optional Features untuk Future Release
- [ ] Approval history/log
- [ ] SMS/Email notification ke peminjam saat disetujui
- [ ] Bulk approval (approve multiple at once)
- [ ] Penalty calculation saat pengembalian terlambat
- [ ] Pengembalian flow (return/acceptance)
- [ ] Admin override/cancel approval

---

## 🚀 Deployment Checklist

- [x] Controller methods implemented
- [x] Routes configured
- [x] Views created/updated
- [x] Model relationships verified
- [x] Database fields nullable (id_petugas)
- [x] Validation rules configured
- [x] Error handling implemented
- [x] Flash messages added
- [x] Test data created

**Status**: ✅ READY FOR PRODUCTION
