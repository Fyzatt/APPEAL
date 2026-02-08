<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\DetailPeminjaman;
use App\Models\Pengembalian;
use App\Models\DetailPengembalian;
use Illuminate\Support\Facades\Auth;

class PeminjamanPeminjamController extends Controller
{
    // Menampilkan list peminjaman milik user yang login
    public function index()
    {
        $user = Auth::user();
        
        // Get semua peminjaman user dengan detail alat
        $peminjaman = Peminjaman::with([
            'alat' => function ($query) {
                $query->select('id_detail', 'id_peminjaman', 'id_alat', 'qty', 'created_at', 'updated_at');
            },
            'alat.alat' => function ($query) {
                $query->select('id_alat', 'nama_alat', 'id_kategori', 'created_at', 'updated_at');
            },
            'user'
        ])
            ->where('id_user', $user->id_user)
            ->orderBy('id_peminjaman', 'desc')
            ->get();

        return view('peminjam.peminjaman', compact('peminjaman'));
    }

    // Menampilkan detail satu peminjaman
    public function detail($id)
    {
        $user = Auth::user();
        
        // Get peminjaman dengan authorized user saja
        $peminjaman = Peminjaman::with([
            'alat' => function ($query) {
                $query->select('id_detail', 'id_peminjaman', 'id_alat', 'qty', 'created_at', 'updated_at');
            },
            'alat.alat' => function ($query) {
                $query->select('id_alat', 'nama_alat', 'id_kategori', 'created_at', 'updated_at');
            },
            'alat.alat.kategori' => function ($query) {
                $query->select('id_kategori', 'nama_kategori', 'created_at', 'updated_at');
            },
            'user',
            'petugas'
        ])
            ->where('id_user', $user->id_user)
            ->where('id_peminjaman', $id)
            ->firstOrFail();

        return view('peminjam.peminjaman-detail', compact('peminjaman'));
    }

    // Menampilkan form pengembalian alat
    public function formPengembalian($id)
    {
        $user = Auth::user();
        
        // Get peminjaman yang sudah disetujui (status = dipinjam)
        $peminjaman = Peminjaman::with([
            'alat' => function ($query) {
                $query->select('id_detail', 'id_peminjaman', 'id_alat', 'qty', 'created_at', 'updated_at');
            },
            'alat.alat' => function ($query) {
                $query->select('id_alat', 'nama_alat', 'id_kategori', 'created_at', 'updated_at');
            },
            'alat.alat.kategori' => function ($query) {
                $query->select('id_kategori', 'nama_kategori', 'created_at', 'updated_at');
            },
            'user',
            'petugas'
        ])
            ->where('id_user', $user->id_user)
            ->where('id_peminjaman', $id)
            ->where('status', 'dipinjam')
            ->firstOrFail();

        return view('peminjam.pengembalian-form', compact('peminjaman'));
    }

    // Proses pengembalian alat
    public function processPengembalian(\Illuminate\Http\Request $request, $id)
    {
        $user = Auth::user();
        
        // Get peminjaman dengan detail alat
        $peminjaman = Peminjaman::with('alat')
            ->where('id_user', $user->id_user)
            ->where('id_peminjaman', $id)
            ->where('status', 'dipinjam')
            ->firstOrFail();

        // Buat record pengembalian
        $pengembalian = Pengembalian::create([
            'id_peminjaman' => $peminjaman->id_peminjaman,
            'tanggal_kembali' => now()->toDateString(),
        ]);

        // Buat detail pengembalian untuk setiap alat
        foreach ($peminjaman->alat as $detail) {
            DetailPengembalian::create([
                'id_pengembalian' => $pengembalian->id_pengembalian,
                'id_alat' => $detail->id_alat,
                'qty' => $detail->qty,
            ]);
        }

        // Update status menjadi dikembalikan
        $peminjaman->update([
            'status' => 'dikembalikan',
        ]);

        \Log::info('Peminjaman ID ' . $id . ' dikembalikan oleh peminjam ' . $user->id_user . '. Pengembalian ID: ' . $pengembalian->id_pengembalian);

        return redirect()->route('peminjaman.index')
            ->with('success', '✅ Alat telah berhasil dikembalikan!');
    }
}
