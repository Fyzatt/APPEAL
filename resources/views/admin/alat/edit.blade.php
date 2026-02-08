@extends('admin.layout')

@section('title', 'Edit Alat')
@section('page-title', 'Edit Alat')

@section('content')
<!-- Breadcrumb -->
<div class="breadcrumb">
    <a href="{{ route('dashboard') }}"><i class="fas fa-home"></i> Dashboard</a>
    <i class="fas fa-chevron-right"></i>
    <a href="{{ route('admin.kategori.index') }}">Kelola Kategori</a>
    <i class="fas fa-chevron-right"></i>
    <a href="{{ route('admin.alat.index', $kategori->id_kategori) }}">{{ $kategori->nama_kategori }}</a>
    <i class="fas fa-chevron-right"></i>
    <span>Edit Alat</span>
</div>

<!-- Page Header -->
<div class="page-header">
    <div>
        <h2>Edit Alat</h2>
        <p style="color: #6b7280; font-size: 13px; margin-top: 4px;">Kategori: <strong>{{ $kategori->nama_kategori }}</strong> | Alat: <strong>{{ $alat->nama_alat }}</strong></p>
    </div>
</div>

<!-- Alerts -->
@if($message = Session::get('info'))
    <div class="alert alert-info">
        <i class="fas fa-info-circle"></i>
        <div>{{ $message }}</div>
    </div>
@endif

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
    <form action="{{ route('admin.alat.update', [$kategori->id_kategori, $alat->id_alat]) }}" method="POST">
        @csrf
        @method('PUT')

        <!-- Nama Alat -->
        <div class="form-group">
            <label for="nama_alat" style="font-weight: 600; color: #1f2937; margin-bottom: 8px; display: block;">
                Nama Alat <span style="color: #ef4444;">*</span>
            </label>
            <input type="text" name="nama_alat" id="nama_alat" value="{{ old('nama_alat', $alat->nama_alat) }}" 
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
            <input type="number" name="jumlah_stok" id="jumlah_stok" value="{{ old('jumlah_stok', $alat->jumlah_stok) }}" 
                   min="0"
                   style="width: 100%; padding: 10px 12px; border: 1px solid {{ $errors->has('jumlah_stok') ? '#ef4444' : '#d1d5db' }}; border-radius: 8px; font-size: 14px; transition: border-color 0.3s; box-sizing: border-box;"
                   placeholder="Contoh: 5"
                   required>
            @if($errors->has('jumlah_stok'))
                <span style="color: #ef4444; font-size: 12px; margin-top: 4px; display: block;">{{ $errors->first('jumlah_stok') }}</span>
            @endif
            <span style="font-size: 12px; color: #6b7280; margin-top: 4px; display: block;">Jumlah alat tidak boleh negatif. Status akan otomatis menjadi "Tidak Tersedia" jika stok 0</span>
        </div>

        <!-- Current Status Information -->
        <div style="background: #f3f4f6; border-left: 4px solid #3b82f6; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
            <p style="margin: 0; font-size: 13px; color: #1f2937;">
                <strong>Status Saat Ini:</strong> 
                @if($alat->jumlah_stok <= 0)
                    <span style="color: #ef4444;">Tidak Tersedia</span>
                @else
                    <span style="color: #10b981;">Tersedia</span>
                @endif
            </p>
            <p style="margin: 4px 0 0 0; font-size: 12px; color: #6b7280;">Status akan otomatis disesuaikan berdasarkan jumlah stok setelah disimpan.</p>
        </div>

        <!-- Form Actions -->
        <div style="display: flex; gap: 12px; justify-content: flex-end; margin-top: 30px; padding-top: 20px; border-top: 1px solid #e5e7eb;">
            <a href="{{ route('admin.alat.index', $kategori->id_kategori) }}" class="btn btn-secondary" style="padding: 10px 20px;">
                <i class="fas fa-times"></i> Batal
            </a>
            <button type="submit" class="btn btn-primary" style="padding: 10px 20px;">
                <i class="fas fa-save"></i> Simpan Perubahan
            </button>
        </div>
    </form>
</div>

@endsection
