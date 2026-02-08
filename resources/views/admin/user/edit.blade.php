@extends('admin.layout')

@section('title', 'Edit User')
@section('page-title', 'Edit User')

@section('content')
<!-- Breadcrumb -->
<div class="breadcrumb">
    <a href="{{ route('dashboard') }}"><i class="fas fa-home"></i> Dashboard</a>
    <i class="fas fa-chevron-right"></i>
    <a href="{{ route('admin.user.index') }}">Kelola User</a>
    <i class="fas fa-chevron-right"></i>
    <span>Edit User</span>
</div>

<!-- Page Header -->
<div class="page-header">
    <div>
        <h2>Edit User</h2>
        <p style="color: #6b7280; font-size: 13px; margin-top: 4px;">Ubah informasi pengguna: <strong>{{ $user->name }}</strong></p>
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
    <form action="{{ route('admin.user.update', $user->id_user) }}" method="POST">
        @csrf
        @method('PUT')

        <!-- Name -->
        <div class="form-group">
            <label for="name" style="font-weight: 600; color: #1f2937; margin-bottom: 8px; display: block;">
                Nama <span style="color: #ef4444;">*</span>
            </label>
            <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" 
                   style="width: 100%; padding: 10px 12px; border: 1px solid {{ $errors->has('name') ? '#ef4444' : '#d1d5db' }}; border-radius: 8px; font-size: 14px; transition: border-color 0.3s; box-sizing: border-box;"
                   placeholder="Budi"
                   required>
            @if($errors->has('name'))
                <span style="color: #ef4444; font-size: 12px; margin-top: 4px; display: block;">{{ $errors->first('name') }}</span>
            @endif
        </div>

        <!-- Username -->
        <div class="form-group">
            <label for="username" style="font-weight: 600; color: #1f2937; margin-bottom: 8px; display: block;">
                Username <span style="color: #ef4444;">*</span>
            </label>
            <input type="text" name="username" id="username" value="{{ old('username', $user->username) }}"
                   style="width: 100%; padding: 10px 12px; border: 1px solid {{ $errors->has('username') ? '#ef4444' : '#d1d5db' }}; border-radius: 8px; font-size: 14px; transition: border-color 0.3s; box-sizing: border-box;"
                   placeholder="Contoh: budi123"
                   required>
            @if($errors->has('username'))
                <span style="color: #ef4444; font-size: 12px; margin-top: 4px; display: block;">{{ $errors->first('username') }}</span>
            @endif
        </div>

        <!-- Email -->
        <div class="form-group">
            <label for="email" style="font-weight: 600; color: #1f2937; margin-bottom: 8px; display: block;">
                Email <span style="color: #ef4444;">*</span>
            </label>
            <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}"
                   style="width: 100%; padding: 10px 12px; border: 1px solid {{ $errors->has('email') ? '#ef4444' : '#d1d5db' }}; border-radius: 8px; font-size: 14px; transition: border-color 0.3s; box-sizing: border-box;"
                   placeholder="budi@email.com"
                   required>
            @if($errors->has('email'))
                <span style="color: #ef4444; font-size: 12px; margin-top: 4px; display: block;">{{ $errors->first('email') }}</span>
            @endif
        </div>

        <!-- Password -->
        <div class="form-group">
            <label for="password" style="font-weight: 600; color: #1f2937; margin-bottom: 8px; display: block;">
                Password Baru (Kosongkan jika tidak ingin mengubah)
            </label>
            <input type="password" name="password" id="password"
                   style="width: 100%; padding: 10px 12px; border: 1px solid {{ $errors->has('password') ? '#ef4444' : '#d1d5db' }}; border-radius: 8px; font-size: 14px; transition: border-color 0.3s; box-sizing: border-box;"
                   placeholder="Masukkan password baru (minimal 8 karakter)">
            @if($errors->has('password'))
                <span style="color: #ef4444; font-size: 12px; margin-top: 4px; display: block;">{{ $errors->first('password') }}</span>
            @endif
            <span style="font-size: 12px; color: #6b7280; margin-top: 4px; display: block;">Minimal 6 karakter</span>
        </div>

        <!-- Password Confirmation -->
        <div class="form-group">
            <label for="password_confirmation" style="font-weight: 600; color: #1f2937; margin-bottom: 8px; display: block;">
                Konfirmasi Password Baru
            </label>
            <input type="password" name="password_confirmation" id="password_confirmation"
                   style="width: 100%; padding: 10px 12px; border: 1px solid {{ $errors->has('password_confirmation') ? '#ef4444' : '#d1d5db' }}; border-radius: 8px; font-size: 14px; transition: border-color 0.3s; box-sizing: border-box;"
                   placeholder="Ulangi password baru">
            @if($errors->has('password_confirmation'))
                <span style="color: #ef4444; font-size: 12px; margin-top: 4px; display: block;">{{ $errors->first('password_confirmation') }}</span>
            @endif
        </div>

        <!-- Role -->
        <div class="form-group">
            <label for="role" style="font-weight: 600; color: #1f2937; margin-bottom: 8px; display: block;">
                Role <span style="color: #ef4444;">*</span>
            </label>
            <select name="role" id="role"
                    style="width: 100%; padding: 10px 12px; border: 1px solid {{ $errors->has('role') ? '#ef4444' : '#d1d5db' }}; border-radius: 8px; font-size: 14px; transition: border-color 0.3s; box-sizing: border-box;"
                    required>
                <option value="peminjam" {{ old('role', $user->role) === 'peminjam' ? 'selected' : '' }}>Peminjam</option>
                <option value="petugas" {{ old('role', $user->role) === 'petugas' ? 'selected' : '' }}>Petugas</option>
                <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Admin</option>
            </select>
            @if($errors->has('role'))
                <span style="color: #ef4444; font-size: 12px; margin-top: 4px; display: block;">{{ $errors->first('role') }}</span>
            @endif
        </div>

        <!-- Form Actions -->
        <div style="display: flex; gap: 12px; justify-content: flex-end; margin-top: 30px; padding-top: 20px; border-top: 1px solid #e5e7eb;">
            <a href="{{ route('admin.user.index') }}" class="btn btn-secondary" style="padding: 10px 20px;">
                <i class="fas fa-times"></i> Batal
            </a>
            <button type="submit" class="btn btn-primary" style="padding: 10px 20px;">
                <i class="fas fa-save"></i> Simpan Perubahan
            </button>
        </div>
    </form>
</div>

@endsection
