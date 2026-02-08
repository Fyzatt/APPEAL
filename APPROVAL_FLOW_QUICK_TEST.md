# 🚀 APPROVAL FLOW - QUICK START GUIDE

## Setup (One-time)

### 1. Ensure test data exists
```bash
cd c:\xampp\htdocs\peminjaman-alat
php artisan db:seed --class=SimulasiPeminjamanSeeder
```

**Output**: Peminjaman #7 created with status PENDING

### 2. Start Laravel server (if not running)
```bash
php artisan serve
```
Server runs at: http://127.0.0.1:8000

---

## Testing Flow - Step by Step

### 👤 STEP 1: LOGIN AS PETUGAS
```
URL: http://localhost/peminjaman-alat/login
Username: petugas
Password: password123
(or use any petugas account if petugas user exists)
```

### 📋 STEP 2: VIEW DASHBOARD
```
URL: http://localhost/peminjaman-alat/petugas/dashboard
Expected:
  ✅ See navbar with "Peminjaman" active
  ✅ See section "📋 Peminjaman Menunggu Persetujuan"
  ✅ Table shows peminjaman #7
  ✅ Columns: No, ID, Peminjam, Email, Phone, Tanggal, Action
  ✅ Action column has "Persetujui" button
```

### 📝 STEP 3: CLICK APPROVAL FORM
```
URL: http://localhost/peminjaman-alat/petugas/peminjaman/7/approval
Expected:
  ✅ Header: "Persetujuan Peminjaman"
  ✅ Peminjam info cards:
     - Nama: Peminjam Test
     - Email: (from database)
     - Phone: (from database)
     - ID: 7
  
  ✅ Alat list:
     1. Bola Sepak (Kategori, Qty: 1)
     2. Bola Voli (Kategori, Qty: 1)
     3. Bola Basket (Kategori, Qty: 1)
     4. Raket Badminton (Kategori, Qty: 1)
     5. Matras Yoga (Kategori, Qty: 1)
  
  ✅ Form with 2 date inputs:
     - Tgl Disetujui (default: today)
     - Tgl Pengembalian (default: today+3)
  
  ✅ Buttons:
     - ✅ Setujui Peminjaman (green)
     - ❌ Tolak (red)
```

### ✅ STEP 4: FILL AND SUBMIT APPROVAL
```
Action:
  1. Leave dates as default (auto-filled)
  2. OR: Manually set dates
     - Tgl Disetujui: 2024-12-20
     - Tgl Pengembalian: 2024-12-23
  3. Click "✅ Setujui Peminjaman"

Expected:
  ✅ Page redirects to /petugas/dashboard
  ✅ Green success message shows:
     "✅ Peminjaman telah disetujui! Tanggal pengembalian: [date]"
  ✅ Section "📋 Peminjaman Menunggu Persetujuan" is now EMPTY
  ✅ Section "✅ Peminjaman yang Disetujui" now shows peminjaman #7:
     - ID: 7
     - Peminjam: Peminjam Test
     - Alat: All 5 items with (Qty: 1)
     - Tgl Disetujui: 2024-12-20
     - Tgl Pengembalian: 2024-12-23
     - Petugas: (current petugas name)
```

### 🔍 STEP 5: VERIFY DATABASE
```bash
# Login to MySQL
cd c:\xampp\mysql\bin
mysql -u root

# Select database
use db_peminjaman_alat;

# Check peminjaman table
SELECT id_peminjaman, status, id_petugas, tgl_disetujui, tgl_pengembalian 
FROM peminjaman 
WHERE id_peminjaman = 7;

Expected output:
┌─────────────────┬─────────┬────────────┬──────────────┬──────────────────┐
│ id_peminjaman   │ status  │ id_petugas │ tgl_disetujui│tgl_pengembalian  │
├─────────────────┼─────────┼────────────┼──────────────┼──────────────────┤
│ 7               │dipinjam │ 1          │ 2024-12-20   │ 2024-12-23       │
└─────────────────┴─────────┴────────────┴──────────────┴──────────────────┘
```

### 👥 STEP 6: CHECK AS PEMINJAM
```
Action:
  1. Logout from petugas account
  2. Login as peminjam: peminjam_test / password123

URL: http://localhost/peminjaman-alat/peminjaman
Expected:
  ✅ See peminjaman #7 in list
  ✅ Status shows: "dipinjam" (not "pending" anymore)
  ✅ Click "Lihat Detail" to see:
     - All 5 alat listed
     - Tanggal pengembalian: 2024-12-23
     - Status badge: dipinjam
```

---

## REJECTION TEST (Optional)

### 1️⃣ CREATE ANOTHER TEST PEMINJAMAN
```bash
# Run seeder again to create new peminjaman
php artisan db:seed --class=SimulasiPeminjamanSeeder
# This creates peminjaman #8 (or next ID)
```

### 2️⃣ REJECT IT
```
URL: /petugas/dashboard
Action:
  1. Click "Persetujui" on new peminjaman
  2. In approval form, click "❌ Tolak"
  3. Confirm in modal dialog

Expected:
  ✅ Redirects to dashboard with message: "❌ Peminjaman telah ditolak"
  ✅ Peminjaman moved to section "❌ Peminjaman yang Ditolak"
  ✅ Status = 'ditolak' in database
```

### 3️⃣ VERIFY STOK RESTORED
```bash
mysql> SELECT id_alat, nama_alat, jumlah_stok FROM alat WHERE id_alat IN (1,2,3,4,5);

Compare with:
  - Before rejection: [values after approval]
  - After rejection: [values + 1 for each item]
```

---

## ERROR SCENARIOS - EXPECTED BEHAVIOR

### ❌ Invalid Date (pengembalian < disetujui)
```
Action: 
  - Set Tgl Disetujui: 2024-12-25
  - Set Tgl Pengembalian: 2024-12-20
  - Click "✅ Setujui"

Expected:
  ✅ Client-side validation shows error:
     "Tanggal pengembalian harus setelah tanggal persetujuan"
  ✅ Form does NOT submit
  ✅ Data NOT saved to database
```

### ❌ Already Processed Peminjaman
```
Action:
  1. Approve peminjaman #7 (status → dipinjam)
  2. Try accessing form again:
     URL: /petugas/peminjaman/7/approval

Expected:
  ✅ Shows error: "Peminjaman ini sudah diproses sebelumnya"
  OR redirects to dashboard
```

### ❌ Unauthorized Access
```
Action:
  1. Login as peminjam (not petugas)
  2. Try accessing: /petugas/dashboard

Expected:
  ✅ Middleware blocks access
  ✅ Shows: 403 Forbidden
  OR redirects to dashboard
```

---

## DATABASE QUERIES - VERIFICATION

### Check All Peminjaman Statuses
```sql
SELECT id_peminjaman, id_user, status, tgl_disetujui, tgl_pengembalian 
FROM peminjaman 
ORDER BY id_peminjaman DESC;
```

### Check Stok Before/After
```sql
SELECT id_alat, nama_alat, jumlah_stok 
FROM alat 
WHERE id_alat IN (1,2,3,4,5) 
ORDER BY id_alat;
```

### Check Who Approved
```sql
SELECT p.id_peminjaman, p.status, u.name as petugas, p.tgl_disetujui 
FROM peminjaman p 
LEFT JOIN users u ON p.id_petugas = u.id_user 
WHERE p.id_peminjaman = 7;
```

---

## LOGS - TROUBLESHOOTING

### View Application Logs
```bash
cd c:\xampp\htdocs\peminjaman-alat
# Real-time log tail
Get-Content storage/logs/laravel.log -Tail 50 -Wait

# Or search for specific peminjaman
Select-String -Path storage/logs/laravel.log -Pattern "Peminjaman ID 7"
```

### Expected Log Entries
```
[2024-12-20 10:30:45] local.INFO: Peminjaman ID 7 disetujui oleh petugas 1
[2024-12-20 10:35:12] local.INFO: Peminjaman ID 8 ditolak oleh petugas 1
```

---

## FEATURES TO VERIFY

- [x] Dashboard loads without error
- [x] Pending peminjaman appears in list
- [x] Clicking "Persetujui" shows form
- [x] Form displays all alat
- [x] Dates have default values
- [x] Date validation works (client-side)
- [x] Form submits successfully
- [x] Database updates (status, dates, id_petugas)
- [x] Success message displays
- [x] Dashboard refreshes automatically
- [x] Peminjaman moved to "Disetujui" section
- [x] Peminjam sees status update
- [x] Reject button works
- [x] Stok restores on rejection
- [x] Ditolak section shows rejected items

---

## COMMON ISSUES & FIXES

### 🔴 Dashboard shows blank table
**Cause**: No pending peminjaman
**Fix**: Run seeder `php artisan db:seed --class=SimulasiPeminjamanSeeder`

### 🔴 Form page shows 404
**Cause**: Route not registered or peminjaman not found
**Fix**: 
  ```bash
  php artisan route:list | grep peminjaman
  # Verify peminjaman #7 exists in database
  ```

### 🔴 Dates not saving
**Cause**: Format mismatch (HTML date inputs send Y-m-d)
**Fix**: Verify controller validation allows Y-m-d format

### 🔴 Stok not restoring
**Cause**: DetailPeminjaman relationship issue
**Fix**: Check `$detail->alat->increment()` syntax

### 🔴 Petugas name shows NULL
**Cause**: `id_petugas` not populated yet
**Fix**: Approval must set `id_petugas` to current user

---

## SUCCESS INDICATORS ✅

You know it's working when:
1. ✅ Peminjaman moves from "Pending" to "Approved" section
2. ✅ Dates appear in database
3. ✅ Peminjam sees "dipinjam" status (not "pending")
4. ✅ Success message displays on approval
5. ✅ Stok updates in database
6. ✅ No errors in logs
7. ✅ All form validations work

---

## PERFORMANCE NOTES

**Query Optimization**:
- Eager loading prevents N+1 queries
- Indexes on status and id_user recommended
- Joins optimized for reports

**Expected Response Times**:
- Dashboard load: < 500ms
- Form load: < 300ms
- Approval process: < 200ms

---

**Last Updated**: 2024
**Testing Version**: 1.0
**Status**: Ready for QA

