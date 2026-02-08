<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\User;
use App\Models\Alat;
use App\Models\DetailPeminjaman;
use Illuminate\Http\Request;

class AdminPeminjamanController extends Controller
{
    public function index()
    {
        $peminjamans = Peminjaman::with(['user','alat','petugas'])->get();
        return view('admin.peminjaman.index', compact('peminjamans'));
    }

    public function create()
    {
        $users = User::where('role', 'peminjam')->get();
        $alats = Alat::all();
        return view('admin.peminjaman.create', compact('users','alats'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_user' => 'required|exists:users,id_user',
            'id_alat' => 'required|exists:alat,id_alat',
            'email' => 'nullable|email',
            'phone' => 'nullable|string',
            'qty' => 'required|integer|min:1',
        ]);

        // Prepare peminjaman data (exclude alat & qty - stored in detail)
        $peminjamanData = $validated;
        unset($peminjamanData['id_alat'], $peminjamanData['qty']);
        
        // Set status otomatis menjadi pending
        $peminjamanData['status'] = 'pending';

        $p = Peminjaman::create($peminjamanData);

        // create detail record
        DetailPeminjaman::create([
            'id_peminjaman' => $p->id_peminjaman,
            'id_alat' => $validated['id_alat'],
            'qty' => $validated['qty'],
        ]);

        // adjust stock on alat
        $alat = Alat::find($validated['id_alat']);
        if ($alat) {
            $alat->adjustStock(-1 * (int)$validated['qty']);
        }

        return redirect()->route('admin.peminjaman.index')
                        ->with('success', 'Peminjaman berhasil ditambahkan');
    }

    public function edit($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $detail = $peminjaman->alat()->first();
        $peminjaman->selected_alat = $detail->id_alat ?? null;
        $peminjaman->selected_qty = $detail->qty ?? 1;
        $users = User::where('role', 'peminjam')->get();
        $alats = Alat::all();
        return view('admin.peminjaman.edit', compact('peminjaman','users','alats'));
    }

    public function update(Request $request, $id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        $validated = $request->validate([
            'id_user' => 'required|exists:users,id_user',
            'id_alat' => 'required|exists:alat,id_alat',
            'email' => 'nullable|email',
            'phone' => 'nullable|string',
            'qty' => 'required|integer|min:1',
        ]);

        // Update main peminjaman data (exclude alat & qty)
        $peminjamanData = $validated;
        unset($peminjamanData['id_alat'], $peminjamanData['qty']);
        $peminjaman->update($peminjamanData);

        // Handle detail peminjaman and stock adjustments
        $detail = $peminjaman->alat()->first();
        $oldAlatId = $detail->id_alat ?? null;
        $oldQty = $detail->qty ?? 0;
        $newAlatId = $validated['id_alat'];
        $newQty = (int)$validated['qty'];

        if ($detail) {
            // If alat changed, restore old alat stock and deduct new alat stock
            if ($oldAlatId && $oldAlatId != $newAlatId) {
                $oldAlat = Alat::find($oldAlatId);
                if ($oldAlat) $oldAlat->adjustStock((int)$oldQty); // restore

                $newAlat = Alat::find($newAlatId);
                if ($newAlat) $newAlat->adjustStock(-$newQty);
            } else {
                // same alat: adjust by difference
                $diff = $newQty - (int)$oldQty;
                if ($diff !== 0) {
                    $alat = Alat::find($newAlatId);
                    if ($alat) $alat->adjustStock(-$diff);
                }
            }

            $detail->update(['id_alat' => $newAlatId, 'qty' => $newQty]);
        } else {
            // create new detail
            DetailPeminjaman::create([
                'id_peminjaman' => $peminjaman->id_peminjaman,
                'id_alat' => $newAlatId,
                'qty' => $newQty,
            ]);
            $alat = Alat::find($newAlatId);
            if ($alat) $alat->adjustStock(-$newQty);
        }

        return redirect()->route('admin.peminjaman.index')
                        ->with('success', 'Peminjaman berhasil diperbarui');
    }

    public function destroy($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $peminjaman->delete();

        return redirect()->route('admin.peminjaman.index')
                        ->with('success', 'Peminjaman berhasil dihapus');
    }
}
