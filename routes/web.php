<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AlatController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PeminjamanPeminjamController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AdminKategoriController;
use App\Http\Controllers\Admin\AdminAlatController;
use App\Http\Controllers\Admin\AdminPeminjamanController;
use App\Http\Controllers\Admin\AdminPengembalianController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/login');
});

// auth
Route::get('/login', [AuthController::class, 'login'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'loginProcess'])->middleware('guest');

Route::get('/register', [AuthController::class, 'register'])->name('register')->middleware('guest');
Route::post('/register', [AuthController::class, 'registerProcess'])->middleware('guest');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// dashboard
use App\Http\Controllers\Admin\DashboardController;

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware('auth')->name('dashboard');

// lupa password
Route::get('/forgot-password', [AuthController::class, 'forgotPassword'])->name('password.request')->middleware('guest');
Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->middleware('guest');

Route::get('/reset-password/{token}', [AuthController::class, 'resetPassword'])->middleware('guest');
Route::post('/reset-password', [AuthController::class, 'resetPasswordProcess'])->middleware('guest');

// alat - hanya untuk role peminjam
Route::middleware(['auth', 'role:peminjam'])->group(function () {
    Route::get('/alat/kategori', [AlatController::class, 'kategori'])->name('alat.kategori');
    Route::get('/alat/daftar/{id_kategori}', [AlatController::class, 'daftar'])->name('alat.daftar');

    // Cart & Checkout for peminjam
    Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
    Route::post('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::get('/cart/count', [CartController::class, 'count'])->name('cart.count');

    Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout.show');
    Route::get('/checkout/now/{id}', [CheckoutController::class, 'now'])->name('checkout.now');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

    // Peminjaman status untuk peminjam
    Route::get('/peminjaman', [PeminjamanPeminjamController::class, 'index'])->name('peminjaman.index');
    Route::get('/peminjaman/{id}', [PeminjamanPeminjamController::class, 'detail'])->name('peminjaman.detail');
    
    // Pengembalian alat
    Route::get('/peminjaman/{id}/pengembalian', [PeminjamanPeminjamController::class, 'formPengembalian'])->name('peminjaman.form-pengembalian');
    Route::post('/peminjaman/{id}/pengembalian', [PeminjamanPeminjamController::class, 'processPengembalian'])->name('peminjaman.process-pengembalian');
});

// petugas - dashboard dan peminjaman
Route::middleware(['auth', 'role:petugas'])->name('petugas.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'petugasDashboard'])->name('dashboard');
    
    Route::get('/approval', [PeminjamanController::class, 'indexPetugas'])->name('approval');
    
    // Approval form
    Route::get('/peminjaman/{id}/approval', [PeminjamanController::class, 'formApproval'])->name('peminjaman.form-approval');
    
    // Approval & Rejection
    Route::post('/peminjaman/{id}/setujui', [PeminjamanController::class, 'setujuiPeminjaman'])->name('peminjaman.setujui');
    Route::post('/peminjaman/{id}/tolak', [PeminjamanController::class, 'tolakPeminjaman'])->name('peminjaman.tolak');
    
    Route::post('/pengembalian/{id}/verifikasi', [PeminjamanController::class, 'verifikasiPengembalian'])->name('pengembalian.verifikasi');
    
        // Monitor pengembalian
        Route::get('/monitor-pengembalian', [PeminjamanController::class, 'monitorPengembalian'])->name('monitor-pengembalian');
});

// admin - user management
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    // User CRUD
    Route::get('/user', [AdminUserController::class, 'index'])->name('user.index');
    Route::get('/user/create', [AdminUserController::class, 'create'])->name('user.create');
    Route::post('/user', [AdminUserController::class, 'store'])->name('user.store');
    Route::get('/user/{id}/edit', [AdminUserController::class, 'edit'])->name('user.edit');
    Route::put('/user/{id}', [AdminUserController::class, 'update'])->name('user.update');
    Route::delete('/user/{id}', [AdminUserController::class, 'destroy'])->name('user.destroy');
    
    // Kategori CRUD
    Route::get('/kategori', [AdminKategoriController::class, 'index'])->name('kategori.index');
    Route::get('/kategori/create', [AdminKategoriController::class, 'create'])->name('kategori.create');
    Route::post('/kategori', [AdminKategoriController::class, 'store'])->name('kategori.store');
    Route::get('/kategori/{id}/edit', [AdminKategoriController::class, 'edit'])->name('kategori.edit');
    Route::put('/kategori/{id}', [AdminKategoriController::class, 'update'])->name('kategori.update');
    Route::delete('/kategori/{id}', [AdminKategoriController::class, 'destroy'])->name('kategori.destroy');
    
    // Peminjaman CRUD
    Route::get('/peminjaman', [AdminPeminjamanController::class, 'index'])->name('peminjaman.index');
    Route::get('/peminjaman/create', [AdminPeminjamanController::class, 'create'])->name('peminjaman.create');
    Route::post('/peminjaman', [AdminPeminjamanController::class, 'store'])->name('peminjaman.store');
    Route::get('/peminjaman/{id}/edit', [AdminPeminjamanController::class, 'edit'])->name('peminjaman.edit');
    Route::put('/peminjaman/{id}', [AdminPeminjamanController::class, 'update'])->name('peminjaman.update');
    Route::delete('/peminjaman/{id}', [AdminPeminjamanController::class, 'destroy'])->name('peminjaman.destroy');
    
    // Pengembalian CRUD
    Route::get('/pengembalian', [AdminPengembalianController::class, 'index'])->name('pengembalian.index');
    Route::get('/pengembalian/create', [AdminPengembalianController::class, 'create'])->name('pengembalian.create');
    Route::post('/pengembalian', [AdminPengembalianController::class, 'store'])->name('pengembalian.store');
    Route::get('/pengembalian/{id}/edit', [AdminPengembalianController::class, 'edit'])->name('pengembalian.edit');
    Route::put('/pengembalian/{id}', [AdminPengembalianController::class, 'update'])->name('pengembalian.update');
    Route::delete('/pengembalian/{id}', [AdminPengembalianController::class, 'destroy'])->name('pengembalian.destroy');
    
    // Alat CRUD per Kategori
    Route::get('/alat/{id_kategori}', [AdminAlatController::class, 'index'])->name('alat.index');
    Route::get('/alat/{id_kategori}/create', [AdminAlatController::class, 'create'])->name('alat.create');
    Route::post('/alat/{id_kategori}', [AdminAlatController::class, 'store'])->name('alat.store');
    Route::get('/alat/{id_kategori}/{id_alat}/edit', [AdminAlatController::class, 'edit'])->name('alat.edit');
    Route::put('/alat/{id_kategori}/{id_alat}', [AdminAlatController::class, 'update'])->name('alat.update');
    Route::delete('/alat/{id_kategori}/{id_alat}', [AdminAlatController::class, 'destroy'])->name('alat.destroy');
});


