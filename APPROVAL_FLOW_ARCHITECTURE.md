# 📊 APPROVAL FLOW - ARCHITECTURE & WORKFLOW DIAGRAM

## 🔄 Complete Workflow Diagram

```
┌─────────────────────────────────────────────────────────────────────────────┐
│                          PEMINJAMAN ALAT SYSTEM                             │
│                      Approval Flow Architecture v1.0                        │
└─────────────────────────────────────────────────────────────────────────────┘

┌──────────────────┐          ┌─────────────────┐          ┌─────────────────┐
│   PEMINJAM       │          │   CHECKOUT      │          │  PEMINJAMAN DB  │
│                  │          │                 │          │                 │
│ 1. Browse Alat   │──────→   │ Cart/Direct     │  ──→     │ Status: PENDING │
│ 2. Add to Cart   │          │ Checkout        │          │ Email: ✓        │
│ 3. Checkout      │          │ (Consolidated)  │          │ Phone: ✓        │
│ 4. View Status   │          │                 │          └─────────────────┘
│                  │          └─────────────────┘                    ↓
└──────────────────┘                                    ┌──────────────────────┐
       ↑                                                │  PETUGAS DASHBOARD   │
       │                                                │  /petugas/dashboard  │
       │                                                │                      │
       │◄──────────────────────────────────────────────│ 📋 PENDING LIST      │
       │        STATUS UPDATE                          │ ✅ APPROVED LIST     │
       │        (peminjaman status)                    │ ❌ REJECTED LIST     │
       │                                                │                      │
       │                                                │ Each has Actions →   │
       │                                                └─────────┬────────────┘
       │                                                          │
       │                        ┌─────────────────────────────────┤
       │                        │                                 │
       │                  ┌─────▼──────────────┐         ┌────────▼──────────┐
       │                  │  APPROVAL FORM     │         │  REJECT FLOW      │
       │                  │  /approval/{id}    │         │                   │
       │                  │                    │         │ 1. Click Tolak    │
       │                  │ • Peminjam Info    │         │ 2. Modal Confirm  │
       │                  │ • Alat List        │         │ 3. POST tolak     │
       │                  │ • Date Inputs      │         │ 4. Stok Restored  │
       │                  │   - tgl_disetujui  │         │ 5. Status=ditolak │
       │                  │   - tgl_pengembalian         └───────────────────┘
       │                  │                    │
       │                  │ Actions:           │
       │                  │ • ✅ Setujui       │
       │                  │ • ❌ Tolak         │
       │                  └─────┬──────────────┘
       │                        │
       │            ┌───────────┴────────────┐
       │            │                        │
       │      ┌─────▼──────┐         ┌─────▼──────┐
       │      │  APPROVAL  │         │ REJECTION  │
       │      │  FLOW      │         │ FLOW       │
       │      │            │         │            │
       │      │ 1. Validate│         │ 1. Check   │
       │      │    Dates   │         │    Status  │
       │      │ 2. Update  │         │ 2. Restore │
       │      │    Status  │         │    Stock   │
       │      │ 3. Save    │         │ 3. Set     │
       │      │    Petugas │         │    Petugas │
       │      │ 4. Save    │         │ 4. Update  │
       │      │    Dates   │         │    Status  │
       │      │ 5. Redirect│         │ 5. Redirect│
       │      │    Back    │         │    Back    │
       │      └─────┬──────┘         └─────┬──────┘
       │            │                      │
       └────────────┴──────────┬───────────┘
                               │
                     ┌─────────▼──────────┐
                     │  DATABASE UPDATE   │
                     │                    │
                     │ peminjaman table:  │
                     │ • status update    │
                     │ • id_petugas set   │
                     │ • dates saved      │
                     │                    │
                     │ alat table:        │
                     │ • stok update      │
                     │ • (if rejection)   │
                     │                    │
                     │ detail_peminjaman  │
                     │ • unchanged        │
                     └─────────┬──────────┘
                               │
                     ┌─────────▼──────────┐
                     │  SUCCESS MESSAGE   │
                     │  Redirect Dashboard│
                     │  Flash Notification│
                     └───────────────────┘
```

---

## 📋 Data Flow Diagram

```
┌─────────────────┐
│  HTTP REQUEST   │
│  Checkout Form  │
└────────┬────────┘
         │
         │ POST /checkout
         ▼
┌─────────────────────────────────────┐
│ CheckoutController::store()         │
│ (Already Working)                   │
│                                     │
│ • Validate input                    │
│ • Get alat from session/cart        │
│ • Create Peminjaman (email✓phone✓) │
│ • Create DetailPeminjaman           │
│ • Decrement stok                    │
└────────┬────────────────────────────┘
         │
         │ SAVE
         ▼
┌──────────────────────────────────────┐
│      DATABASE: peminjaman            │
│  ┌────────────────────────────────┐  │
│  │ id_peminjaman  | 7             │  │
│  │ id_user        | 7             │  │
│  │ id_petugas     | NULL          │  │
│  │ status         | PENDING       │  │◄─── STATUS = PENDING
│  │ email          | test@mail.com │  │◄─── EMAIL SAVED
│  │ phone          | 081234567890  │  │◄─── PHONE SAVED
│  │ tgl_disetujui  | NULL          │  │
│  │ tgl_pengembalian| NULL         │  │
│  │ created_at     | 2024-12-20    │  │
│  └────────────────────────────────┘  │
└──────────────────────────────────────┘
         │
         │ NEXT: Petugas Approval
         ▼
┌────────────────────────────────┐
│ Petugas Views Dashboard         │
│ GET /petugas/dashboard          │
└────────┬───────────────────────┘
         │
         │ indexPetugas() Method
         ▼
┌────────────────────────────────────────┐
│ PeminjamanController::indexPetugas()   │
│                                        │
│ Query 1: $peminjamanPending            │
│ ├─ SELECT WHERE status='pending'       │
│ ├─ with(['user', 'alat.alat'])        │
│ └─ Result: Peminjaman #7              │
│                                        │
│ Query 2: $peminjamanDipinjam           │
│ ├─ SELECT WHERE status='dipinjam'      │
│ ├─ with(['user', 'alat', 'petugas'])  │
│ └─ Result: (empty)                     │
│                                        │
│ Query 3: $peminjamanDitolak            │
│ ├─ SELECT WHERE status='ditolak'       │
│ └─ Result: (empty)                     │
│                                        │
│ Return: view('petugas.dashboard', ...) │
└────────┬───────────────────────────────┘
         │
         ▼
┌─────────────────────────────────┐
│ Dashboard View Renders           │
│ Shows 3 Sections with Tables     │
│                                 │
│ 1️⃣ Pending (Peminjaman #7)     │
│    ID | Peminjam | Email | ... │
│    7  | Test     | test@...    │
│                                 │
│ 2️⃣ Disetujui (empty)           │
│                                 │
│ 3️⃣ Ditolak (empty)             │
└─────────────────────────────────┘
         │
         │ Petugas clicks "Persetujui"
         ▼
┌──────────────────────────────────┐
│ GET /petugas/peminjaman/7/approval│
└────────┬─────────────────────────┘
         │
         │ formApproval($id) Method
         ▼
┌──────────────────────────────────────┐
│ PeminjamanController::formApproval()  │
│                                      │
│ $peminjaman = Peminjaman             │
│   ::with(['user', 'alat.alat',      │
│           'alat.alat.kategori'])    │
│   ::where('status', 'pending')      │
│   ::findOrFail(7)                   │
│                                      │
│ Result:                              │
│ ├─ id_peminjaman: 7                 │
│ ├─ user.name: "Peminjam Test"       │
│ ├─ email: "test@mail.com"           │
│ ├─ phone: "081234567890"            │
│ └─ alat: [array of 5 items]         │
│    ├─ Bola Sepak (Kategori, Qty:1)  │
│    ├─ Bola Voli (Kategori, Qty:1)   │
│    └─ ... (3 more items)            │
│                                      │
│ Return: view('approval-form', ...)  │
└──────────────────────────────────────┘
         │
         ▼
┌─────────────────────────────────────┐
│ Approval Form Renders               │
│ ────────────────────────────────────│
│                                     │
│ Peminjam Info:                      │
│ • Nama: Peminjam Test               │
│ • Email: test@mail.com              │
│ • Phone: 081234567890               │
│ • ID: 7                             │
│                                     │
│ Alat List:                          │
│ • Bola Sepak (Kategori: ...) Qty:1  │
│ • Bola Voli (Kategori: ...) Qty:1   │
│ • Bola Basket (Kategori: ...) Qty:1 │
│ • Raket Badminton Qty:1             │
│ • Matras Yoga Qty:1                 │
│                                     │
│ Form Inputs:                        │
│ • Tgl Disetujui: [today]            │
│ • Tgl Pengembalian: [today+3]       │
│                                     │
│ Buttons:                            │
│ • ✅ Setujui Peminjaman             │
│ • ❌ Tolak (with modal)             │
└─────────────────────────────────────┘
         │
         │ Petugas fills form & clicks Submit
         ▼
┌──────────────────────────────────────┐
│ POST /petugas/peminjaman/7/setujui   │
│                                      │
│ Request Data:                        │
│ {                                    │
│   tgl_disetujui: "2024-12-20",      │
│   tgl_pengembalian: "2024-12-23",   │
│   _token: "..."                      │
│ }                                    │
└────────┬─────────────────────────────┘
         │
         ▼
┌────────────────────────────────────────┐
│ setujuiPeminjaman(Request, $id)        │
│                                        │
│ Step 1: Validate                       │
│ ├─ tgl_disetujui (required, date)     │
│ └─ tgl_pengembalian (after)           │
│    └─ Must be after tgl_disetujui     │
│                                        │
│ Step 2: Get Peminjaman                 │
│ └─ Check status == 'pending'           │
│                                        │
│ Step 3: Update Database                │
│ ├─ id_petugas = Auth::user()->id      │
│ ├─ tgl_disetujui = "2024-12-20"       │
│ ├─ tgl_pengembalian = "2024-12-23"    │
│ └─ status = "dipinjam"                │
│                                        │
│ Step 4: Redirect                       │
│ └─ route('petugas.dashboard')         │
│    with success message               │
└────────┬───────────────────────────────┘
         │
         │ SAVE TO DB
         ▼
┌──────────────────────────────────────┐
│      DATABASE: peminjaman (UPDATED)  │
│  ┌────────────────────────────────┐  │
│  │ id_peminjaman  | 7             │  │
│  │ id_user        | 7             │  │
│  │ id_petugas     | 1             │  │◄─── SET
│  │ status         | DIPINJAM      │  │◄─── UPDATED
│  │ email          | test@mail.com │  │
│  │ phone          | 081234567890  │  │
│  │ tgl_disetujui  | 2024-12-20    │  │◄─── SET
│  │ tgl_pengembalian| 2024-12-23   │  │◄─── SET
│  │ created_at     | 2024-12-20    │  │
│  │ updated_at     | 2024-12-20    │  │◄─── UPDATED
│  └────────────────────────────────┘  │
└──────────────────────────────────────┘
         │
         │ REDIRECT
         ▼
┌──────────────────────────────────────┐
│ Dashboard Refresh                    │
│ Success Message:                     │
│ "✅ Peminjaman telah disetujui!     │
│  Tanggal pengembalian: 2024-12-23"  │
│                                      │
│ Updated Display:                     │
│ • Peminjaman #7 moved to             │
│   "Disetujui" section                │
│ • Status shows: dipinjam             │
│ • Dates visible                      │
│ • Petugas name shows                 │
└──────────────────────────────────────┘
         │
         │ Peminjam logs in to check status
         ▼
┌──────────────────────────────────────┐
│ Peminjam View: /peminjaman           │
│                                      │
│ Riwayat Peminjaman:                  │
│ ID | Status | Alat | Tgl Kembali    │
│ 7  | dipinjam | 5 item | 2024-12-23 │
│                                      │
│ Status: 🟢 DIPINJAM (not pending!)   │
└──────────────────────────────────────┘
```

---

## 🏗️ System Architecture

```
┌──────────────────────────────────────────────────────────────────┐
│                        APPLICATION LAYER                         │
├──────────────────────────────────────────────────────────────────┤
│                                                                  │
│  ┌────────────────────┐        ┌──────────────────────────┐     │
│  │   ROUTES           │        │   VIEWS                  │     │
│  │ (routes/web.php)   │        │ (resources/views)        │     │
│  │                    │◄──────►│                          │     │
│  │ GET /dashboard     │        │ • dashboard.blade.php    │     │
│  │ GET /approval/{id} │        │ • approval-form.blade.php│     │
│  │ POST /setujui/{id} │        │ • existing views         │     │
│  │ POST /tolak/{id}   │        │                          │     │
│  └────────┬───────────┘        └──────────────────────────┘     │
│           │                                                     │
│           └──────────────────────┬──────────────────────────────┘
│                                  │
│  ┌────────────────────────────────▼────────────────────────┐    │
│  │   CONTROLLERS                                            │    │
│  │   (app/Http/Controllers)                                │    │
│  │                                                          │    │
│  │   PeminjamanController:                                 │    │
│  │   • indexPetugas() ─────────────────┐                  │    │
│  │   • formApproval($id) ──────────────┼─ Fetch Data     │    │
│  │   • setujuiPeminjaman(Request,$id) ─┼─ Process Logic │    │
│  │   • tolakPeminjaman(Request,$id) ───┘                  │    │
│  │                                                          │    │
│  │   CheckoutController: (existing)                        │    │
│  │   • store() ─ Creates peminjaman with email/phone       │    │
│  └──────────────────────────┬─────────────────────────────┘    │
│                             │                                  │
│  ┌──────────────────────────▼──────────────────────────┐       │
│  │   MODELS                                            │       │
│  │   (app/Models)                                      │       │
│  │                                                      │       │
│  │   Peminjaman                                        │       │
│  │   ├─ user() → belongsTo(User)                       │       │
│  │   ├─ petugas() → belongsTo(User, 'id_petugas')     │       │
│  │   ├─ alat() → hasMany(DetailPeminjaman)            │       │
│  │   └─ pengembalian() → hasOne(Pengembalian)         │       │
│  │                                                      │       │
│  │   DetailPeminjaman                                  │       │
│  │   ├─ peminjaman() → belongsTo(Peminjaman)         │       │
│  │   └─ alat() → belongsTo(Alat, 'id_alat')          │       │
│  │                                                      │       │
│  │   User, Alat, Kategori (existing)                  │       │
│  └──────────────────────────┬──────────────────────────┘       │
│                             │                                  │
└─────────────────────────────┼──────────────────────────────────┘
                              │
┌─────────────────────────────▼──────────────────────────────────┐
│                        DATA LAYER                              │
├──────────────────────────────────────────────────────────────────┤
│                                                                  │
│  ┌──────────────────────────────────────────────────────────┐  │
│  │                   DATABASE: MySQL                        │  │
│  │                                                          │  │
│  │  ┌──────────────────────────────────────────────────┐   │  │
│  │  │ peminjaman                                       │   │  │
│  │  │ ─────────────────────────────────────────────────│   │  │
│  │  │ id_peminjaman (PK)                              │   │  │
│  │  │ id_user (FK) ◄── Current status                │   │  │
│  │  │ id_petugas (FK, nullable) ◄── Set on approval │   │  │
│  │  │ status (pending|dipinjam|ditolak|dikembalikan) │   │  │
│  │  │ email (NOT NULL)                               │   │  │
│  │  │ phone (NOT NULL)                               │   │  │
│  │  │ tgl_disetujui (nullable) ◄── Set on approval   │   │  │
│  │  │ tgl_pengembalian (nullable) ◄── Set on approval│   │  │
│  │  │ created_at, updated_at                         │   │  │
│  │  └──────────────────────────────────────────────────┘   │  │
│  │                                                          │  │
│  │  ┌──────────────────────────────────────────────────┐   │  │
│  │  │ detail_peminjaman                                │   │  │
│  │  │ ─────────────────────────────────────────────────│   │  │
│  │  │ id_detail (PK)                                  │   │  │
│  │  │ id_peminjaman (FK) → peminjaman.id_peminjaman  │   │  │
│  │  │ id_alat (FK) → alat.id_alat                    │   │  │
│  │  │ qty (int)                                       │   │  │
│  │  └──────────────────────────────────────────────────┘   │  │
│  │                                                          │  │
│  │  ┌──────────────────────────────────────────────────┐   │  │
│  │  │ alat (existing)                                 │   │  │
│  │  │ ─────────────────────────────────────────────────│   │  │
│  │  │ id_alat, nama_alat, jumlah_stok (updated)      │   │  │
│  │  └──────────────────────────────────────────────────┘   │  │
│  │                                                          │  │
│  │  Other tables: users, kategori, pengembalian, ...       │  │
│  │                                                          │  │
│  └──────────────────────────────────────────────────────────┘  │
│                                                                  │
└──────────────────────────────────────────────────────────────────┘
```

---

## 🔐 Security Architecture

```
┌─────────────────────────────────────────┐
│  HTTP REQUEST                           │
│  /petugas/dashboard                     │
└────────────┬────────────────────────────┘
             │
             ▼
┌─────────────────────────────────────────┐
│  MIDDLEWARE STACK                       │
│  1. web (CSRF protection)               │
│  2. auth (Must be logged in)            │
│  3. role:petugas (Must be petugas)     │
│                                         │
│  ✅ If all pass → Continue             │
│  ❌ If any fail → Abort with 403       │
└────────────┬────────────────────────────┘
             │
             ▼
┌─────────────────────────────────────────┐
│  CONTROLLER METHOD                      │
│  PeminjamanController::indexPetugas()  │
│                                         │
│  • Can modify only peminjaman of       │
│    status = pending/dipinjam/ditolak   │
│  • Cannot see other user's peminjaman  │
│  • Cannot escalate privileges          │
│                                         │
│  Query builder adds filters:           │
│  └─ where('status', '...')             │
└────────────┬────────────────────────────┘
             │
             ▼
┌─────────────────────────────────────────┐
│  DATABASE LEVEL                         │
│  • User isolation via id_user           │
│  • Status enum validation               │
│  • Foreign key constraints              │
│  • NOT NULL constraints                 │
│  • Timestamp tracking                   │
└─────────────────────────────────────────┘
```

---

## 📈 Scalability Considerations

```
Performance Optimization:

┌─────────────────────────────────────────┐
│ QUERIES & INDEXES                       │
│                                         │
│ Query 1: where status='pending'         │
│ └─ Index on: status, created_at        │
│                                         │
│ Query 2: where status='dipinjam'       │
│ └─ Index on: status, tgl_pengembalian  │
│                                         │
│ Query 3: with(['user', 'alat.alat'])   │
│ └─ Eager loading prevents N+1          │
│                                         │
│ Estimated Query Time:                  │
│ • Dashboard load: ~50-100ms            │
│ • Form display: ~30-50ms               │
│ • Approval process: ~50-100ms          │
│                                         │
│ With proper indexing:                  │
│ • Can handle 1000+ daily approvals     │
│ • <500ms response time at peak         │
│                                         │
└─────────────────────────────────────────┘
```

---

**Architecture Version**: 1.0  
**Last Updated**: 2024  
**Status**: Production Ready  

