<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Alat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AlatController extends Controller
{
    // Halaman kategori alat
    public function kategori()
    {
        $kategoris = Kategori::all();
        return view('alat.kategori', compact('kategoris'));
    }

    // Halaman daftar alat berdasarkan kategori
    public function daftar($id_kategori)
    {
        $kategori = Kategori::find($id_kategori);
        
        if (!$kategori) {
            return redirect()->route('alat.kategori')->with('error', 'Kategori tidak ditemukan');
        }

        $alat = Alat::where('id_kategori', $id_kategori)->get();
        $userRole = Auth::user()->role;

        return view('alat.daftar', compact('kategori', 'alat', 'userRole'));
    }
}
