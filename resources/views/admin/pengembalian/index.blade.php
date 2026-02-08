@extends('admin.layout')

@section('title', 'Kelola Pengembalian')
@section('page-title', 'Kelola Pengembalian')

@section('content')
<!-- Breadcrumb -->
<div class="breadcrumb">
    <a href="{{ route('dashboard') }}"><i class="fas fa-home"></i> Dashboard</a>
    <i class="fas fa-chevron-right"></i>
    <span>Kelola Pengembalian</span>
</div>

<!-- Page Header -->
<div class="page-header">
    <h2>Kelola Pengembalian</h2>
    <div class="page-header-actions">
        <a href="{{ route('admin.pengembalian.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Pengembalian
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

<!-- Pengembalian Table -->
@if($pengembalians->count() > 0)
    <style>
        .table-clean table{width:100%; border-collapse:collapse}
        .table-clean th,.table-clean td{padding:12px 10px; border-bottom:1px solid #eef2f2; vertical-align:middle}
        .table-clean th{background:#f8fafc; color:#374151; font-weight:600; font-size:13px}
        .table-clean th:nth-child(1), .table-clean td:nth-child(1){width:60px; text-align:center}
        .table-clean td:nth-child(2){text-align:left}
        .table-clean th:nth-child(3), .table-clean td:nth-child(3){text-align:center; width:120px}
        .table-clean th:nth-child(4), .table-clean td:nth-child(4){text-align:center; width:120px}
        .table-clean th:nth-child(5), .table-clean td:nth-child(5){text-align:left}
        .table-clean th:nth-child(6), .table-clean td:nth-child(6){text-align:center}
        .table-clean th:nth-child(7), .table-clean td:nth-child(7){text-align:center}
        .table-clean th:nth-child(8), .table-clean td:nth-child(8){text-align:center}
        .table-clean .action-buttons a, .table-clean .action-buttons button{margin:0 4px}
        .table-clean .badge-inline{display:inline-block; padding:4px 8px; border-radius:12px; margin:2px; background:transparent}
    </style>
    <div class="table-responsive table-clean">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Peminjam</th>
                    <th>ID Peminjaman</th>
                    <th>ID Alat</th>
                    <th>Nama Alat</th>
                    <th>Tanggal Pengembalian</th>
                    <th>Alat</th>
                    <th style="width:150px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pengembalians as $i => $pengembalian)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>
                            <strong>{{ optional($pengembalian->peminjaman->user)->name ?? '—' }}</strong>
                        </td>
                        <td>
                            {{ $pengembalian->id_peminjaman ?? ($pengembalian->peminjaman->id_peminjaman ?? '—') }}
                        </td>
                        <td>
                            @if($pengembalian->detail && $pengembalian->detail->count() > 0)
                                @foreach($pengembalian->detail as $det)
                                    <span class="badge-inline">{{ $det->id_alat }}</span>
                                @endforeach
                            @else
                                —
                            @endif
                        </td>
                        <td>
                            @if($pengembalian->detail && $pengembalian->detail->count() > 0)
                                @foreach($pengembalian->detail as $det)
                                    <span class="badge-inline">{{ optional($det->alat)->nama_alat ?? '—' }}</span>
                                @endforeach
                            @else
                                —
                            @endif
                        </td>
                        <td>{{ optional($pengembalian->created_at)->format('d/m/Y H:i') ?? '—' }}</td>
                        <td>
                            <span class="badge-inline" style="border-radius:20px; padding:4px 12px; font-weight:600">{{ optional($pengembalian->detail)->count() ?? 0 }} item</span>
                        </td>
                        <td>
                            <div class="action-buttons" style="justify-content: center;">
                                <a href="{{ route('admin.pengembalian.edit', $pengembalian->id_pengembalian) }}" class="btn btn-edit">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <button type="button" class="btn btn-delete" onclick="openDeleteModal({{ $pengembalian->id_pengembalian }})">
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
        <div class="empty-state-icon"><i class="fas fa-undo-alt"></i></div>
        <div class="empty-state-title">Belum ada pengembalian</div>
        <div class="empty-state-text">Mulai dengan membuat pengembalian baru</div>
    </div>
@endif

<!-- Delete Modal -->
<div id="deleteModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 2000; align-items: center; justify-content: center;">
    <div style="background: white; border-radius: 12px; padding: 30px; max-width: 400px; width: 90%; box-shadow: 0 20px 60px rgba(0,0,0,0.3);">
        <div style="font-size: 18px; font-weight: 700; color: #1f2937; margin-bottom: 12px;">
            <i class="fas fa-exclamation-triangle" style="color: #ef4444; margin-right: 8px;"></i> Konfirmasi Penghapusan
        </div>
        <div style="color: #4b5563; margin-bottom: 24px;">
            Apakah Anda yakin ingin menghapus pengembalian ini?<br>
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
    function openDeleteModal(pengembalianId) {
        document.getElementById('deleteForm').action = '{{ route("admin.pengembalian.destroy", ":id") }}'.replace(':id', pengembalianId);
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