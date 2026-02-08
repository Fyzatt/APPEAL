@extends('admin.layout')

@section('title', 'Kelola Peminjaman')
@section('page-title', 'Kelola Peminjaman')

@section('content')
<!-- Breadcrumb -->
<div class="breadcrumb">
    <a href="{{ route('dashboard') }}"><i class="fas fa-home"></i> Dashboard</a>
    <i class="fas fa-chevron-right"></i>
    <span>Kelola Peminjaman</span>
</div>

<!-- Page Header -->
<div class="page-header">
    <h2>Kelola Peminjaman</h2>
    <div class="page-header-actions">
        <a href="{{ route('admin.peminjaman.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Peminjaman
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

<!-- Statistics -->
<div class="dashboard-grid" style="margin-bottom: 30px;">
    <div class="stat-card blue">
        <div class="stat-icon"><i class="fas fa-hourglass-start"></i></div>
        <div class="stat-title">Menunggu Persetujuan</div>
        <div class="stat-value">{{ $peminjamans->where('status', 'pending')->count() }}</div>
    </div>
    <div class="stat-card purple">
        <div class="stat-icon"><i class="fas fa-hand-holding-heart"></i></div>
        <div class="stat-title">Sedang Dipinjam</div>
        <div class="stat-value">{{ $peminjamans->where('status', 'dipinjam')->count() }}</div>
    </div>
    <div class="stat-card green">
        <div class="stat-icon"><i class="fas fa-undo"></i></div>
        <div class="stat-title">Dikembalikan</div>
        <div class="stat-value">{{ $peminjamans->where('status', 'dikembalikan')->count() }}</div>
    </div>
    <div class="stat-card red">
        <div class="stat-icon"><i class="fas fa-times-circle"></i></div>
        <div class="stat-title">Ditolak</div>
        <div class="stat-value">{{ $peminjamans->where('status', 'ditolak')->count() }}</div>
    </div>
</div>

<!-- Peminjaman Table -->
@if($peminjamans->count() > 0)
    <style>
        .table-clean table{width:100%; border-collapse:collapse}
        .table-clean th,.table-clean td{padding:12px 12px; border-bottom:1px solid #eef2f2; vertical-align:middle}
        .table-clean th{background:#f8fafc; color:#374151; font-weight:600; font-size:13px}
        /* Column widths and alignment */
        .table-clean th:nth-child(1), .table-clean td:nth-child(1){width:60px; text-align:center}
        .table-clean th:nth-child(2), .table-clean td:nth-child(2){text-align:left; width:220px}
        .table-clean th:nth-child(3), .table-clean td:nth-child(3){text-align:left; width:220px}
        .table-clean th:nth-child(4), .table-clean td:nth-child(4){text-align:left; width:140px}
        .table-clean th:nth-child(5), .table-clean td:nth-child(5){text-align:left; width:260px}
        .table-clean th:nth-child(6), .table-clean td:nth-child(6){text-align:right; width:80px}
        .table-clean th:nth-child(7), .table-clean td:nth-child(7){text-align:center; width:140px}
        .table-clean th:nth-child(8), .table-clean td:nth-child(8){text-align:center; width:120px}
        .table-clean th:nth-child(9), .table-clean td:nth-child(9){text-align:center; width:150px}

        /* Badge / alat name styling: truncate long names with ellipsis */
        .table-clean .badge-inline{display:inline-block; padding:4px 8px; border-radius:12px; margin:2px; background:transparent; max-width:220px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; vertical-align:middle}

        /* Action buttons group */
        .table-clean .action-buttons{display:flex; gap:8px; justify-content:center}
        .table-clean .action-buttons .btn{padding:6px 10px}
    </style>
    <div class="table-responsive table-clean">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Peminjam</th>
                    <th>Email</th>
                    <th>No HP</th>
                    <th>Alat</th>
                    <th>Qty</th>
                    <th>Tanggal DiSetujui</th>
                    <th style="width:150px">Status</th>
                    <th style="width:150px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($peminjamans->where('status', '!=', 'dikembalikan') as $i => $peminjaman)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td><strong>{{ optional($peminjaman->user)->name ?? '—' }}</strong></td>
                        <td>{{ $peminjaman->email ?? optional($peminjaman->user)->email ?? '—' }}</td>
                        <td>{{ $peminjaman->phone ?? optional($peminjaman->user)->phone ?? '—' }}</td>
                        <td>
                            @if($peminjaman->alat && $peminjaman->alat->count() > 0)
                                @foreach($peminjaman->alat as $det)
                                    <span class="badge-inline">{{ optional($det->alat)->nama_alat ?? '—' }}</span>
                                @endforeach
                            @else
                                —
                            @endif
                        </td>
                        <td>
                            @if($peminjaman->alat && $peminjaman->alat->count() > 0)
                                @foreach($peminjaman->alat as $det)
                                    <span class="badge-inline">{{ $det->qty }}</span>
                                @endforeach
                            @else
                                —
                            @endif
                        </td>
                        <td>{{ optional($peminjaman->tgl_disetujui)->format('d/m/Y') ?? '—' }}</td>
                        <td style="text-align: center;">
                            @if($peminjaman->status === 'pending')
                                <span style="display: inline-block; background: #fef3c7; color: #78350f; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600;">
                                    <i class="fas fa-hourglass-half"></i> Pending
                                </span>
                            @elseif($peminjaman->status === 'dipinjam')
                                <span style="display: inline-block; background: #dbeafe; color: #0c2340; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600;">
                                    <i class="fas fa-hand-holding"></i> Dipinjam
                                </span>
                            @elseif($peminjaman->status === 'dikembalikan')
                                <span style="display: inline-block; background: #f0fdf4; color: #15803d; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600;">
                                    <i class="fas fa-check"></i> Dikembalikan
                                </span>
                            @else
                                <span style="display: inline-block; background: #fee2e2; color: #991b1b; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600;">
                                    <i class="fas fa-times"></i> Ditolak
                                </span>
                            @endif
                        </td>
                        <td>
                            <div class="action-buttons" style="justify-content: center;">
                                <a href="{{ route('admin.peminjaman.edit', $peminjaman->id_peminjaman) }}" class="btn btn-edit">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <button type="button" class="btn btn-delete" onclick="openDeleteModal({{ $peminjaman->id_peminjaman }})">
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
        <div class="empty-state-icon"><i class="fas fa-handshake"></i></div>
        <div class="empty-state-title">Belum ada peminjaman</div>
        <div class="empty-state-text">Mulai dengan membuat peminjaman baru</div>
    </div>
@endif

<!-- Delete Modal -->
<div id="deleteModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 2000; align-items: center; justify-content: center;">
    <div style="background: white; border-radius: 12px; padding: 30px; max-width: 400px; width: 90%; box-shadow: 0 20px 60px rgba(0,0,0,0.3);">
        <div style="font-size: 18px; font-weight: 700; color: #1f2937; margin-bottom: 12px;">
            <i class="fas fa-exclamation-triangle" style="color: #ef4444; margin-right: 8px;"></i> Konfirmasi Penghapusan
        </div>
        <div style="color: #4b5563; margin-bottom: 24px;">
            Apakah Anda yakin ingin menghapus peminjaman ini?<br>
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

<style>
    .dashboard-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
    }

    .stat-card {
        background: white;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        border-left: 4px solid;
        transition: all 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.12);
    }

    .stat-card.blue { border-left-color: #3b82f6; }
    .stat-card.purple { border-left-color: #8b5cf6; }
    .stat-card.green { border-left-color: #10b981; }
    .stat-card.red { border-left-color: #ef4444; }

    .stat-icon {
        width: 50px;
        height: 50px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        margin-bottom: 12px;
    }

    .stat-card.blue .stat-icon { background: #eff6ff; color: #3b82f6; }
    .stat-card.purple .stat-icon { background: #faf5ff; color: #8b5cf6; }
    .stat-card.green .stat-icon { background: #f0fdf4; color: #10b981; }
    .stat-card.red .stat-icon { background: #fef2f2; color: #ef4444; }

    .stat-title {
        font-size: 13px;
        color: #6b7280;
        font-weight: 500;
        margin-bottom: 8px;
    }

    .stat-value {
        font-size: 32px;
        font-weight: 700;
        color: #1f2937;
    }
</style>

<script>
    function openDeleteModal(peminjamanId) {
        document.getElementById('deleteForm').action = '{{ route("admin.peminjaman.destroy", ":id") }}'.replace(':id', peminjamanId);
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
