<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Alat;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Models\LogAktivitas;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Render halaman dashboard sesuai role (tanpa redirect)
        if ($user->role === 'admin') {
            return $this->adminDashboard();
        } elseif ($user->role === 'petugas') {
            return $this->petugasDashboard();
        } elseif ($user->role === 'peminjam') {
            return $this->peminjamDashboard();
        } else {
            abort(403, 'Role tidak valid');
        }
    }

    // Dashboard Admin
    private function adminDashboard()
    {
        $totalUsers = User::count();
        $totalAlat = Alat::sum('jumlah_stok');
        $alatDipinjam = Peminjaman::where('status', '!=', 'dikembalikan')->count();
        $alatDikembalikan = Pengembalian::count();
        $alatPending = Peminjaman::where('status', 'pending')->count();
        $alatDitolak = Peminjaman::where('status', 'ditolak')->count();

        $currentYear = Carbon::now()->year;
        $monthLabels = [];
        $borrowedData = [];
        for ($m = 1; $m <= 12; $m++) {
            $monthLabels[] = Carbon::createFromDate($currentYear, $m, 1)->format('M');
            $borrowedData[] = Peminjaman::whereYear('tgl_disetujui', $currentYear)
                ->whereMonth('tgl_disetujui', $m)
                ->count();
        }

        $logs = LogAktivitas::with('user')->orderBy('waktu', 'desc')->limit(20)->get();

        return view('dashboard', compact('totalUsers','totalAlat','alatDipinjam','alatDikembalikan','alatPending','alatDitolak','monthLabels','borrowedData','logs'));
    }

    // Dashboard Petugas - Public method untuk route petugas
    public function petugasDashboard()
    {
        return view('petugas.dashboard-petugas');
    }

    // Dashboard Peminjam
    private function peminjamDashboard()
    {
        // Hanya tampil pinjaman dengan status pending atau dipinjam
        $peminjaman = Peminjaman::where('id_user', Auth::id())
            ->whereIn('status', ['pending', 'dipinjam'])
            ->with([
                'alat' => function ($query) {
                    $query->select('id_detail', 'id_peminjaman', 'id_alat', 'qty', 'created_at', 'updated_at');
                },
                'alat.alat' => function ($query) {
                    $query->select('id_alat', 'nama_alat', 'id_kategori', 'created_at', 'updated_at');
                },
                'petugas'
            ])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('peminjam.dashboard', compact('peminjaman'));
    }
}
