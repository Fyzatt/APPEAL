<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alat;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AdminAlatController extends Controller
{
    /**
     * Display a listing of alat for a specific kategori
     */
    public function index($id_kategori)
    {
        $kategori = Kategori::findOrFail($id_kategori);
        $alats = Alat::where('id_kategori', $id_kategori)->get();
        return view('admin.alat.index', compact('kategori', 'alats'));
    }

    /**
     * Show the form for creating a new alat
     */
    public function create($id_kategori)
    {
        $kategori = Kategori::findOrFail($id_kategori);
        return view('admin.alat.create', compact('kategori'));
    }

    /**
     * Store a newly created alat in database
     */
    public function store(Request $request, $id_kategori)
    {
        $kategori = Kategori::findOrFail($id_kategori);
        
        $validated = $request->validate([
            'nama_alat' => 'required|string|max:255',
            'jumlah_stok' => 'required|integer|min:0',
            'status' => 'nullable|string',
        ], [
            'nama_alat.required' => 'Nama alat harus diisi',
            'jumlah_stok.required' => 'Jumlah stok harus diisi',
            'jumlah_stok.integer' => 'Jumlah stok harus berupa angka',
            'jumlah_stok.min' => 'Jumlah stok tidak boleh negatif',
        ]);

        $validated['id_kategori'] = $id_kategori;

        // determine status value in a DB-safe way: if the 'status' enum supports 'tidak_tersedia', use it;
        // otherwise fallback to 'tersedia' (UI will derive not-available from jumlah_stok)
        $statusValue = ($validated['jumlah_stok'] > 0) ? 'tersedia' : 'tidak_tersedia';
        try {
            $col = DB::selectOne("SELECT COLUMN_TYPE FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'alat' AND COLUMN_NAME = 'status'");
            if ($col && isset($col->COLUMN_TYPE) && strpos($col->COLUMN_TYPE, "'tidak_tersedia'") !== false) {
                // database supports the new value
                $validated['status'] = $statusValue;
            } else {
                // fallback: set to 'tersedia' always (UI will show tidak tersedia if stock==0)
                $validated['status'] = 'tersedia';
            }
        } catch (\Exception $e) {
            $validated['status'] = 'tersedia';
        }

        Alat::create($validated);

        return redirect()->route('admin.alat.index', $id_kategori)
                        ->with('success', 'Alat berhasil ditambahkan');
    }

    /**
     * Show the form for editing the specified alat
     */
    public function edit($id_kategori, $id_alat)
    {
        $kategori = Kategori::findOrFail($id_kategori);
        $alat = Alat::where('id_alat', $id_alat)->where('id_kategori', $id_kategori)->firstOrFail();
        return view('admin.alat.edit', compact('kategori', 'alat'));
    }

    /**
     * Update the specified alat in database
     */
    public function update(Request $request, $id_kategori, $id_alat)
    {
        $kategori = Kategori::findOrFail($id_kategori);
        $alat = Alat::where('id_alat', $id_alat)->where('id_kategori', $id_kategori)->firstOrFail();

        $validated = $request->validate([
            'nama_alat' => 'required|string|max:255',
            'jumlah_stok' => 'required|integer|min:0',
            'status' => 'nullable|string',
        ], [
            'nama_alat.required' => 'Nama alat harus diisi',
            'jumlah_stok.required' => 'Jumlah stok harus diisi',
            'jumlah_stok.integer' => 'Jumlah stok harus berupa angka',
            'jumlah_stok.min' => 'Jumlah stok tidak boleh negatif',
        ]);

        // determine status value safely based on DB enum support
        $statusValue = ($validated['jumlah_stok'] > 0) ? 'tersedia' : 'tidak_tersedia';
        try {
            $col = DB::selectOne("SELECT COLUMN_TYPE FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'alat' AND COLUMN_NAME = 'status'");
            if ($col && isset($col->COLUMN_TYPE) && strpos($col->COLUMN_TYPE, "'tidak_tersedia'") !== false) {
                $validated['status'] = $statusValue;
            } else {
                $validated['status'] = 'tersedia';
            }
        } catch (\Exception $e) {
            $validated['status'] = 'tersedia';
        }

        $alat->update($validated);

        return redirect()->route('admin.alat.index', $id_kategori)
                        ->with('success', 'Alat berhasil diperbarui');
    }

    /**
     * Remove the specified alat from database
     */
    public function destroy($id_kategori, $id_alat)
    {
        $kategori = Kategori::findOrFail($id_kategori);
        $alat = Alat::where('id_alat', $id_alat)->where('id_kategori', $id_kategori)->firstOrFail();

        $alat->delete();

        return redirect()->route('admin.alat.index', $id_kategori)
                        ->with('success', 'Alat berhasil dihapus');
    }
}
