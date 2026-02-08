@extends('admin.layout')

@section('title', 'Edit Kategori')
@section('page-title', 'Edit Kategori')

@section('content')
<!-- Breadcrumb -->
<div class="breadcrumb">
    <a href="{{ route('dashboard') }}"><i class="fas fa-home"></i> Dashboard</a>
    <i class="fas fa-chevron-right"></i>
    <a href="{{ route('admin.kategori.index') }}">Kelola Kategori</a>
    <i class="fas fa-chevron-right"></i>
    <span>Edit Kategori</span>
</div>

<!-- Page Header -->
<div class="page-header">
    <div>
        <h2>Edit Kategori</h2>
        <p style="color: #6b7280; font-size: 13px; margin-top: 4px;">Ubah informasi kategori: <strong>{{ $kategori->nama_kategori }}</strong></p>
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
    <form action="{{ route('admin.kategori.update', $kategori->id_kategori) }}" method="POST">
        @csrf
        @method('PUT')

        <!-- Nama Kategori -->
        <div class="form-group">
            <label for="nama_kategori" style="font-weight: 600; color: #1f2937; margin-bottom: 8px; display: block;">
                Nama Kategori <span style="color: #ef4444;">*</span>
            </label>
            <input type="text" name="nama_kategori" id="nama_kategori" value="{{ old('nama_kategori', $kategori->nama_kategori) }}" 
                   style="width: 100%; padding: 10px 12px; border: 1px solid {{ $errors->has('nama_kategori') ? '#ef4444' : '#d1d5db' }}; border-radius: 8px; font-size: 14px; transition: border-color 0.3s; box-sizing: border-box;"
                   placeholder="Contoh: Bola, Raket, Lapangan, dll"
                   required>
            @if($errors->has('nama_kategori'))
                <span style="color: #ef4444; font-size: 12px; margin-top: 4px; display: block;">{{ $errors->first('nama_kategori') }}</span>
            @endif
            <span style="font-size: 12px; color: #6b7280; margin-top: 4px; display: block;">Berikan nama yang deskriptif untuk kategori alat</span>
        </div>

        <!-- Form Actions -->
        <div style="display: flex; gap: 12px; justify-content: flex-end; margin-top: 30px; padding-top: 20px; border-top: 1px solid #e5e7eb;">
            <a href="{{ route('admin.kategori.index') }}" class="btn btn-secondary" style="padding: 10px 20px;">
                <i class="fas fa-times"></i> Batal
            </a>
            <button type="submit" class="btn btn-primary" style="padding: 10px 20px;">
                <i class="fas fa-save"></i> Simpan Perubahan
            </button>
        </div>
    </form>
</div>

@endsection
