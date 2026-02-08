@extends('admin.layout')

@section('title', 'Tambah Alat')
@section('page-title', 'Tambah Alat')

@section('content')
<!-- Breadcrumb -->
<div class="breadcrumb">
    <a href="{{ route('dashboard') }}"><i class="fas fa-home"></i> Dashboard</a>
    <i class="fas fa-chevron-right"></i>
    <a href="{{ route('admin.kategori.index') }}">Kelola Kategori</a>
    <i class="fas fa-chevron-right"></i>
    <a href="{{ route('admin.alat.index', $kategori->id_kategori) }}">{{ $kategori->nama_kategori }}</a>
    <i class="fas fa-chevron-right"></i>
    <span>Tambah Alat</span>
</div>

<!-- Page Header -->
<div class="page-header">
    <div>
        <h2>Tambah Alat Baru</h2>
        <p style="color: #6b7280; font-size: 13px; margin-top: 4px;">Kategori: <strong>{{ $kategori->nama_kategori }}</strong></p>
    </div>
</div>

<!-- Alerts -->
@if($errors->any())
    <div class="alert alert-error">
        <i class="fas fa-exclamation-circle"></i>
        <div>
            <strong>Terjadi kesalahan:</strong>
            <ul style="margin: 8px 0 0 0; padding-left: 20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif

<!-- Form Container -->
<div style="background: white; border-radius: 12px; padding: 30px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); max-width: 700px;">
    <form action="{{ route('admin.alat.store', $kategori->id_kategori) }}" method="POST">
        @csrf

        <!-- Nama Alat -->
        <div class="form-group">
            <label for="nama_alat" style="font-weight: 600; color: #1f2937; margin-bottom: 8px; display: block;">
                Nama Alat <span style="color: #ef4444;">*</span>
            </label>
            <input type="text" name="nama_alat" id="nama_alat" value="{{ old('nama_alat') }}" 
                   style="width: 100%; padding: 10px 12px; border: 1px solid {{ $errors->has('nama_alat') ? '#ef4444' : '#d1d5db' }}; border-radius: 8px; font-size: 14px; transition: border-color 0.3s; box-sizing: border-box;"
                   placeholder="Contoh: Bola Sepak, Raket Tenis, Matras Yoga"
                   required>
            @if($errors->has('nama_alat'))
                <span style="color: #ef4444; font-size: 12px; margin-top: 4px; display: block;">{{ $errors->first('nama_alat') }}</span>
            @endif
        </div>

        <!-- Jumlah Stok -->
        <div class="form-group">
            <label for="jumlah_stok" style="font-weight: 600; color: #1f2937; margin-bottom: 8px; display: block;">
                Jumlah Stok <span style="color: #ef4444;">*</span>
            </label>
            <input type="number" name="jumlah_stok" id="jumlah_stok" value="{{ old('jumlah_stok', 0) }}" 
                   min="0"
                   style="width: 100%; padding: 10px 12px; border: 1px solid {{ $errors->has('jumlah_stok') ? '#ef4444' : '#d1d5db' }}; border-radius: 8px; font-size: 14px; transition: border-color 0.3s; box-sizing: border-box;"
                   placeholder="Contoh: 5"
                   required>
            @if($errors->has('jumlah_stok'))
                <span style="color: #ef4444; font-size: 12px; margin-top: 4px; display: block;">{{ $errors->first('jumlah_stok') }}</span>
            @endif
            <span style="font-size: 12px; color: #6b7280; margin-top: 4px; display: block;">Jumlah alat tidak boleh negatif. Status akan otomatis menjadi "Tidak Tersedia" jika stok 0</span>
        </div>

        <!-- Form Actions -->
        <div style="display: flex; gap: 12px; justify-content: flex-end; margin-top: 30px; padding-top: 20px; border-top: 1px solid #e5e7eb;">
            <a href="{{ route('admin.alat.index', $kategori->id_kategori) }}" class="btn btn-secondary" style="padding: 10px 20px;">
                <i class="fas fa-times"></i> Batal
            </a>
            <button type="submit" class="btn btn-primary" style="padding: 10px 20px;">
                <i class="fas fa-save"></i> Simpan Alat
            </button>
        </div>
    </form>
</div>

@endsection
