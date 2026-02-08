<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengembalian;
use App\Models\Peminjaman;
use App\Models\DetailPengembalian;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AdminPengembalianController extends Controller
{
    public function index()
    {
        $pengembalians = Pengembalian::with(['peminjaman.user','peminjaman.alat'])->get();
        
        // Hitung denda untuk setiap pengembalian
        foreach ($pengembalians as $pengembalian) {
            $pengembalian->updateDenda();
        }
        
        return view('admin.pengembalian.index', compact('pengembalians'));
    }

    public function create()
    {
        $peminjamans = Peminjaman::where('status', 'dipinjam')->with(['user','alat'])->get();
        return view('admin.pengembalian.create', compact('peminjamans'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_peminjaman' => 'required|exists:peminjaman,id_peminjaman',
            'qty' => 'required|integer|min:1',
            'id_alat' => 'nullable|exists:alat,id_alat',
        ]);

        // Tambahkan tanggal_kembali otomatis
        $validated['tanggal_kembali'] = Carbon::now()->toDateString();

        $pengembalian = Pengembalian::create($validated);
        
        // Simpan detail_pengembalian (ambil alat pertama dari peminjaman)
        try {
            DB::beginTransaction();
            $peminjaman = Peminjaman::with('alat')->find($validated['id_peminjaman']);
            $detailPeminjaman = $peminjaman->alat()->first();
            // prefer id_alat from request, fallback to peminjaman detail
            $idAlat = $request->input('id_alat') ?: ($detailPeminjaman->id_alat ?? $detailPeminjaman->id ?? null);
            if ($idAlat) {
                DetailPengembalian::create([
                    'id_pengembalian' => $pengembalian->id_pengembalian,
                    'id_alat' => $idAlat,
                    'qty' => $request->input('qty', 1),
                ]);
            }

            // Hitung dan update denda otomatis
            $pengembalian->updateDenda();
            // Update status peminjaman menjadi 'dikembalikan'
            $p = Peminjaman::find($validated['id_peminjaman']);
            if ($p) {
                $p->update(['status' => 'dikembalikan']);
            }
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            // optional: delete pengembalian if detail failed
        }

        return redirect()->route('admin.pengembalian.index')->with('success', 'Pengembalian berhasil ditambahkan');
    }

    public function edit($id)
    {
        $pengembalian = Pengembalian::findOrFail($id);
        $peminjamans = Peminjaman::where('status', 'dipinjam')->with(['user','alat'])->get();
        return view('admin.pengembalian.edit', compact('pengembalian','peminjamans'));
    }

    public function update(Request $request, $id)
    {
        $pengembalian = Pengembalian::findOrFail($id);

        $validated = $request->validate([
            'id_peminjaman' => 'required|exists:peminjaman,id_peminjaman',
            'qty' => 'required|integer|min:1',
            'id_alat' => 'nullable|exists:alat,id_alat',
        ]);

        // Tambahkan tanggal_kembali otomatis
        $validated['tanggal_kembali'] = Carbon::now()->toDateString();

        $pengembalian->update($validated);
        
        // Update or create detail_pengembalian
        try {
            DB::beginTransaction();
            $peminjaman = Peminjaman::with('alat')->find($validated['id_peminjaman']);
            $detailPeminjaman = $peminjaman->alat()->first();
            $detail = $pengembalian->detail()->first();
            $qty = $request->input('qty', 1);
            $idAlat = $request->input('id_alat') ?: ($detailPeminjaman->id_alat ?? $detailPeminjaman->id ?? null);
            if ($detail) {
                $detail->update([
                    'id_alat' => $idAlat ?? $detail->id_alat,
                    'qty' => $qty,
                ]);
            } else {
                if ($idAlat) {
                    DetailPengembalian::create([
                        'id_pengembalian' => $pengembalian->id_pengembalian,
                        'id_alat' => $idAlat,
                        'qty' => $qty,
                    ]);
                }
            }

            // Hitung dan update denda otomatis
            $pengembalian->updateDenda();
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
        }

        return redirect()->route('admin.pengembalian.index')->with('success', 'Pengembalian berhasil diperbarui');
    }

    public function destroy($id)
    {
        $pengembalian = Pengembalian::findOrFail($id);
        $pengembalian->delete();

        return redirect()->route('admin.pengembalian.index')->with('success', 'Pengembalian berhasil dihapus');
    }
}
