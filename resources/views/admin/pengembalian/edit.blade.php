@extends('admin.layout')

@section('title', 'Edit Pengembalian')
@section('page-title', 'Edit Pengembalian')

@section('content')
<div class="breadcrumb">
    <a href="{{ route('dashboard') }}"><i class="fas fa-home"></i> Dashboard</a>
    <i class="fas fa-chevron-right"></i>
    <a href="{{ route('admin.pengembalian.index') }}">Kelola Pengembalian</a>
    <i class="fas fa-chevron-right"></i>
    <span>Edit Pengembalian</span>
</div>

<div class="page-header">
    <div>
        <h2>Edit Pengembalian</h2>
        <p style="color:#6b7280; font-size:13px; margin-top:4px;">Perbarui detail pengembalian</p>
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
    <form action="{{ route('admin.pengembalian.update', $pengembalian->id_pengembalian ?? $pengembalian->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label style="font-weight:600; display:block; margin-bottom:8px;">Peminjaman <span style="color:#ef4444">*</span></label>
            <select name="id_peminjaman" id="id_peminjaman" class="form-control" required>
                <option value="">-- Pilih Peminjaman --</option>
                @foreach($peminjamans as $pm)
                    @php
                        $user = $pm->user;
                        if ($user instanceof \Illuminate\Support\Collection) {
                            $user = $user->first();
                        }
                        $userName = optional($user)->name ?? optional($user)->nama ?? '—';

                        $alat = $pm->alat;
                        if ($alat instanceof \Illuminate\Support\Collection) {
                            $alat = $alat->first();
                        }
                        $detailQty = optional($alat)->qty ?? 1;
                        $detailIdAlat = optional($alat)->id_alat ?? optional($alat)->id ?? '';
                    @endphp
                    <option value="{{ $pm->id_peminjaman ?? $pm->id }}" data-qty="{{ $detailQty }}" data-idalat="{{ $detailIdAlat }}" {{ ($pengembalian->id_peminjaman ?? $pengembalian->peminjaman_id) == ($pm->id_peminjaman ?? $pm->id) ? 'selected' : '' }}>{{ $userName }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="id_peminjaman_display" style="font-weight:600; display:block; margin-bottom:8px;">ID Peminjaman (Otomatis)</label>
            <input type="text" id="id_peminjaman_display" class="form-control" placeholder="ID Peminjaman" readonly>
        </div>

        <div class="form-group">
            @php
                // Set initial alat id dari peminjaman terkait jika tersedia
                $existingAlatId = '';
                if (isset($pengembalian) && isset($pengembalian->peminjaman)) {
                    $peminjaman = $pengembalian->peminjaman;
                    $alat = $peminjaman->alat;
                    if ($alat instanceof \Illuminate\Support\Collection) {
                        $alat = $alat->first();
                    }
                    $existingAlatId = optional($alat)->id_alat ?? optional($alat)->id ?? '';
                }
            @endphp
            <label for="id_alat" style="font-weight:600; display:block; margin-bottom:8px;">Alat (ID) (Otomatis)</label>
            <input type="text" name="id_alat" id="id_alat" class="form-control" placeholder="ID Alat" value="{{ old('id_alat', $existingAlatId) }}" readonly>
        </div>

        <div class="form-group">
            @php
                // Ambil qty dari detail_peminjaman terkait peminjaman yang dipilih
                $existingQty = 1;
                if (isset($pengembalian) && isset($pengembalian->peminjaman)) {
                    $peminjaman = $pengembalian->peminjaman;
                    $alat = $peminjaman->alat;
                    if ($alat instanceof \Illuminate\Support\Collection) {
                        $alat = $alat->first();
                    }
                    $existingQty = optional($alat)->qty ?? 1;
                }
            @endphp
            <label for="qty" style="font-weight:600; display:block; margin-bottom:8px;">Qty <span style="color:#ef4444">*</span></label>
            <input type="number" name="qty" id="qty" class="form-control" value="{{ old('qty', $existingQty) }}" min="1" required readonly>
        </div>

        <!-- Keterangan dihapus sesuai permintaan (opsional) -->

        <div style="display:flex; gap:12px; justify-content:flex-end; margin-top:18px;">
            <a href="{{ route('admin.pengembalian.index') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
    </form>
</div>

<script>
    document.getElementById('id_peminjaman').addEventListener('change', function() {
        const peminjamanId = this.value;
        const selected = this.options[this.selectedIndex];
        const qty = selected ? selected.getAttribute('data-qty') : null;
        const idAlat = selected ? selected.getAttribute('data-idalat') : null;
        document.getElementById('id_peminjaman_display').value = peminjamanId || '';
        if (qty !== null) {
            document.getElementById('qty').value = qty;
        }
        if (idAlat !== null) {
            document.getElementById('id_alat').value = idAlat;
        }
    });

    // Trigger auto-fill on page load
    document.getElementById('id_peminjaman').dispatchEvent(new Event('change'));
</script>

@endsection