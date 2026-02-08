@extends('admin.layout')

@section('title', 'Kelola Kategori')
@section('page-title', 'Kelola Kategori')

@section('content')
<!-- Breadcrumb -->
<div class="breadcrumb">
    <a href="{{ route('dashboard') }}"><i class="fas fa-home"></i> Dashboard</a>
    <i class="fas fa-chevron-right"></i>
    <span>Kelola Kategori</span>
</div>

<!-- Page Header -->
<div class="page-header">
    <h2>Kelola Kategori</h2>
    <div class="page-header-actions">
        <a href="{{ route('admin.kategori.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Kategori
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

<!-- Kategoris Table -->
@if($kategoris->count() > 0)
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th style="width: 50px;">No</th>
                    <th>Nama Kategori</th>
                    <th style="width: 100px; text-align: center;">Jumlah Alat</th>
                    <th style="width: 200px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($kategoris as $index => $kategori)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>
                            <strong>{{ $kategori->nama_kategori }}</strong>
                        </td>
                        <td style="text-align: center;">
                            <span style="display: inline-block; background: #dbeafe; color: #0c2340; padding: 4px 12px; border-radius: 20px; font-size: 13px; font-weight: 600;">
                                {{ $kategori->alat->count() }} item
                            </span>
                        </td>
                        <td>
                            <div class="action-buttons" style="justify-content: center;">
                                <a href="{{ route('admin.alat.index', $kategori->id_kategori) }}" class="btn btn-view" title="Kelola Alat">
                                    <i class="fas fa-box"></i> Alat
                                </a>
                                <a href="{{ route('admin.kategori.edit', $kategori->id_kategori) }}" class="btn btn-edit">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <button type="button" class="btn btn-delete" onclick="openDeleteModal({{ $kategori->id_kategori }}, '{{ $kategori->nama_kategori }}')">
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
        <div class="empty-state-icon"><i class="fas fa-folder-open"></i></div>
        <div class="empty-state-title">Belum ada kategori</div>
        <div class="empty-state-text">Mulai dengan membuat kategori alat baru</div>
    </div>
@endif

<!-- Delete Modal -->
<div id="deleteModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 2000; align-items: center; justify-content: center;">
    <div style="background: white; border-radius: 12px; padding: 30px; max-width: 400px; width: 90%; box-shadow: 0 20px 60px rgba(0,0,0,0.3);">
        <div style="font-size: 18px; font-weight: 700; color: #1f2937; margin-bottom: 12px;">
            <i class="fas fa-exclamation-triangle" style="color: #ef4444; margin-right: 8px;"></i> Konfirmasi Penghapusan
        </div>
        <div style="color: #4b5563; margin-bottom: 24px;">
            Apakah Anda yakin ingin menghapus kategori <strong id="kategoriName"></strong>?<br>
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
    function openDeleteModal(id, name) {
        document.getElementById('kategoriName').textContent = name;
        document.getElementById('deleteForm').action = '{{ route("admin.kategori.destroy", ":id") }}'.replace(':id', id);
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
@endsection
