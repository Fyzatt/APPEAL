@extends('admin.layout')

@section('title', 'Kelola Alat')
@section('page-title', 'Kelola Alat')

@section('content')
<!-- Breadcrumb -->
<div class="breadcrumb">
    <a href="{{ route('dashboard') }}"><i class="fas fa-home"></i> Dashboard</a>
    <i class="fas fa-chevron-right"></i>
    <a href="{{ route('admin.kategori.index') }}">Kelola Kategori</a>
    <i class="fas fa-chevron-right"></i>
    <span>{{ $kategori->nama_kategori }}</span>
</div>

<!-- Page Header -->
<div class="page-header">
    <div>
        <h2>Kelola Alat: {{ $kategori->nama_kategori }}</h2>
        <p style="color: #6b7280; font-size: 13px; margin-top: 4px;">Total: {{ $alats->count() }} alat tersedia</p>
    </div>
    <div class="page-header-actions">
        <a href="{{ route('admin.kategori.index') }}" class="btn btn-secondary" title="Kembali">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
        <a href="{{ route('admin.alat.create', $kategori->id_kategori) }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Alat
        </a>
    </div>
</div>

<!-- Alerts -->
@if($message = Session::get('success'))
    <div class="alert alert-success">
        <i class="fas fa-check-circle"></i>
        <div>{{ $message }}</div>
    </div>
@endif

@if($message = Session::get('error'))
    <div class="alert alert-error">
        <i class="fas fa-exclamation-circle"></i>
        <div>{{ $message }}</div>
    </div>
@endif

<!-- Alat Table -->
@if($alats->count() > 0)
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th style="width: 50px;">No</th>
                    <th>Nama Alat</th>
                    <th style="width: 100px; text-align: center;">Stok</th>
                    <th style="width: 100px; text-align: center;">Status</th>
                    <th style="width: 200px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($alats as $index => $alat)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td><strong>{{ $alat->nama_alat }}</strong></td>
                        <td style="text-align: center;">
                            <span style="display: inline-block; background: #dbeafe; color: #0c2340; padding: 4px 12px; border-radius: 20px; font-size: 13px; font-weight: 600;">
                                {{ $alat->jumlah_stok }} item
                            </span>
                        </td>
                        <td style="text-align: center;">
                            @if($alat->jumlah_stok <= 0)
                                <span style="display: inline-block; background: #fef2f2; color: #991b1b; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600;">
                                    <i class="fas fa-times-circle"></i> Tidak Tersedia
                                </span>
                            @else
                                <span style="display: inline-block; background: #f0fdf4; color: #15803d; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600;">
                                    <i class="fas fa-check-circle"></i> Tersedia
                                </span>
                            @endif
                        </td>
                        <td>
                            <div class="action-buttons" style="justify-content: center;">
                                <a href="{{ route('admin.alat.edit', [$kategori->id_kategori, $alat->id_alat]) }}" class="btn btn-edit">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <button type="button" class="btn btn-delete" onclick="handleDelete(this)" data-id="{{ $alat->id_alat }}" data-name="{{ $alat->nama_alat }}">
                                    <i class="fas fa-trash"></i> Hapus
                                </button>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@else
    <div class="empty-state">
        <div class="empty-state-icon"><i class="fas fa-box-open"></i></div>
        <div class="empty-state-title">Belum ada alat di kategori ini</div>
        <div class="empty-state-text">Mulai dengan menambahkan alat baru ke kategori {{ $kategori->nama_kategori }}</div>
    </div>
@endif

<!-- Delete Modal -->
<div id="deleteModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 2000; align-items: center; justify-content: center;">
    <div style="background: white; border-radius: 12px; padding: 30px; max-width: 400px; width: 90%; box-shadow: 0 20px 60px rgba(0,0,0,0.3);">
        <div style="font-size: 18px; font-weight: 700; color: #1f2937; margin-bottom: 12px;">
            <i class="fas fa-exclamation-triangle" style="color: #ef4444; margin-right: 8px;"></i> Konfirmasi Penghapusan
        </div>
        <div style="color: #4b5563; margin-bottom: 24px;">
            Apakah Anda yakin ingin menghapus alat <strong id="alatName"></strong>?<br>
            <small style="color: #9ca3af;">Tindakan ini tidak dapat dibatalkan.</small>
        </div>
        <div style="display: flex; gap: 12px;">
            <button type="button" onclick="closeDeleteModal()" class="btn btn-secondary" style="flex: 1;">
                Batal
            </button>
            <form id="deleteForm" method="POST" style="display: flex; flex: 1;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-delete" style="flex: 1;">
                    <i class="fas fa-trash"></i> Hapus
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    function handleDelete(btn) {
        const id = btn.getAttribute('data-id');
        const name = btn.getAttribute('data-name');
        document.getElementById('alatName').textContent = name;
        document.getElementById('deleteForm').action = '{{ route("admin.alat.destroy", [$kategori->id_kategori, ":id"]) }}'.replace(':id', id);
        document.getElementById('deleteModal').style.display = 'flex';
    }

    function closeDeleteModal() {
        document.getElementById('deleteModal').style.display = 'none';
    }

    // Close modal when clicking outside
    document.getElementById('deleteModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeDeleteModal();
        }
    });
</script>
</body>
</html>
@endsection
