@extends('admin.layout')

@section('title', 'Edit Peminjaman')
@section('page-title', 'Edit Peminjaman')

@section('content')
<div class="breadcrumb">
    <a href="{{ route('dashboard') }}"><i class="fas fa-home"></i> Dashboard</a>
    <i class="fas fa-chevron-right"></i>
    <a href="{{ route('admin.peminjaman.index') }}">Kelola Peminjaman</a>
    <i class="fas fa-chevron-right"></i>
    <span>Edit Peminjaman</span>
</div>

<div class="page-header">
    <div>
        <h2>Edit Peminjaman</h2>
        <p style="color:#6b7280; font-size:13px; margin-top:4px;">Ubah data peminjaman</p>
    </div>
</div>

@if ($errors->any())
    <div class="alert alert-error">
        <i class="fas fa-exclamation-circle"></i>
        <div>
            <strong>Terjadi kesalahan:</strong>
            <ul style="margin:8px 0 0 0; padding-left:18px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif

<div style="background:#fff; padding:28px; border-radius:12px; box-shadow:0 1px 3px rgba(0,0,0,0.06); max-width:800px;">
    <form action="{{ route('admin.peminjaman.update', $peminjaman->id_peminjaman ?? $peminjaman->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label style="font-weight:600; display:block; margin-bottom:8px;">Peminjam <span style="color:#ef4444">*</span></label>
            <select name="id_user" id="id_user" class="form-control" required>
                <option value="">-- Pilih Peminjam --</option>
                @foreach($users as $u)
                    <option value="{{ $u->id_user ?? $u->id }}" data-email="{{ $u->email }}" {{ ($peminjaman->id_user ?? $peminjaman->user_id) == ($u->id_user ?? $u->id) ? 'selected' : '' }}>{{ $u->nama ?? ($u->name ?? $u->email) }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="email" style="font-weight:600; display:block; margin-bottom:8px;">Email (Otomatis)</label>
            <input type="email" name="email" id="email" class="form-control" value="{{ old('email', $peminjaman->email ?? '') }}" placeholder="contoh@email.com" readonly>
            @if($errors->has('email'))
                <span style="color:#ef4444; font-size:12px;">{{ $errors->first('email') }}</span>
            @endif
        </div>

        <div class="form-group">
            <label for="phone" style="font-weight:600; display:block; margin-bottom:8px;">No HP (opsional)</label>
            <input type="tel" name="phone" id="phone" class="form-control" value="{{ old('phone', $peminjaman->phone ?? '') }}" placeholder="08123456789">
            @if($errors->has('phone'))
                <span style="color:#ef4444; font-size:12px;">{{ $errors->first('phone') }}</span>
            @endif
        </div>

        <div class="form-group">
            <label style="font-weight:600; display:block; margin-bottom:8px;">Alat <span style="color:#ef4444">*</span></label>
            <select name="id_alat" class="form-control" required>
                <option value="">-- Pilih Alat --</option>
                @foreach($alats as $a)
                    <option value="{{ $a->id_alat ?? $a->id }}" {{ ($peminjaman->selected_alat ?? ($peminjaman->id_alat ?? $peminjaman->alat_id)) == ($a->id_alat ?? $a->id) ? 'selected' : '' }}>{{ $a->nama_alat ?? ($a->nama ?? $a->nama_alat) }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="qty" style="font-weight:600; display:block; margin-bottom:8px;">Qty <span style="color:#ef4444">*</span></label>
            <input type="number" name="qty" id="qty" class="form-control" value="{{ old('qty', $peminjaman->selected_qty ?? 1) }}" min="1" required>
            @if($errors->has('qty'))
                <span style="color:#ef4444; font-size:12px;">{{ $errors->first('qty') }}</span>
            @endif
        </div>

        <div style="display:flex; gap:12px; justify-content:flex-end; margin-top:18px;">
            <a href="{{ route('admin.peminjaman.index') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
    </form>
</div>

<script>
    document.getElementById('id_user').addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const email = selectedOption.getAttribute('data-email');
        
        if (email) {
            document.getElementById('email').value = email;
        } else {
            document.getElementById('email').value = '';
        }
    });
</script>

@endsection
