<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class PeminjamanController extends Controller
{
    // Halaman dashboard petugas - daftar peminjaman yang perlu disetujui
    public function indexPetugas()
    {
        // Peminjaman yang PENDING (belum disetujui/ditolak)
        $peminjamanPending = Peminjaman::where('status', 'pending')
            ->with(['user', 'alat.alat'])
            ->orderBy('created_at', 'desc')
            ->get();

        // Peminjaman yang DISETUJUI (dipinjam)
        $peminjamanDipinjam = Peminjaman::where('status', 'dipinjam')
            ->whereNotNull('id_petugas')
            ->with(['user', 'alat.alat', 'petugas'])
            ->orderBy('tgl_pengembalian', 'asc')
            ->get();

        // Peminjaman yang DITOLAK
        $peminjamanDitolak = Peminjaman::where('status', 'ditolak')
            ->with(['user', 'petugas'])
            ->orderBy('updated_at', 'desc')
            ->limit(10)
            ->get();

        $logs = LogAktivitas::with('user')->orderBy('waktu', 'desc')->limit(20)->get();

        return view('petugas.kelola-peminjaman', compact(
            'peminjamanPending',
            'peminjamanDipinjam',
            'peminjamanDitolak',
            'logs'
        ));
    }

    // Halaman form approval peminjaman
    public function formApproval($id)
    {
        $peminjaman = Peminjaman::with(['user', 'alat.alat', 'alat.alat.kategori'])
            ->where('status', 'pending')
            ->findOrFail($id);

        return view('petugas.approval-form', compact('peminjaman'));
    }

    // Setujui peminjaman dengan tanggal pengembalian
    public function setujuiPeminjaman(Request $request, $id)
    {
        $request->validate([
            'tgl_pengembalian' => 'required|date|date_format:Y-m-d|after_or_equal:today',
        ], [
            'tgl_pengembalian.required' => 'Tanggal pengembalian wajib diisi',
            'tgl_pengembalian.after_or_equal' => 'Tanggal pengembalian harus hari ini atau lebih lanjut',
        ]);

        $peminjaman = Peminjaman::findOrFail($id);

        if ($peminjaman->status !== 'pending') {
            return back()->with('error', 'Peminjaman ini sudah diproses sebelumnya');
        }

        $peminjaman->update([
            'id_petugas' => Auth::user()->id_user,
            'tgl_disetujui' => now()->toDateString(),
            'tgl_pengembalian' => $request->tgl_pengembalian,
            'status' => 'dipinjam',
        ]);

        \Log::info('Peminjaman ID ' . $id . ' disetujui oleh petugas ' . Auth::user()->id_user);

        return redirect()->route('petugas.dashboard')
            ->with('success', '✅ Peminjaman telah disetujui! Tanggal pengembalian: ' . $request->tgl_pengembalian);
    }

    // Halaman monitor pengembalian untuk petugas
    public function monitorPengembalian()
    {
        $pengembalian = Pengembalian::with(['peminjaman.user', 'detail.alat'])
            ->orderBy('tanggal_kembali', 'desc')
            ->get();

        return view('petugas.monitor-pengembalian', compact('pengembalian'));
    }
}

