@extends('admin.layout')

@section('title', 'Kelola User')
@section('page-title', 'Kelola User')

@section('content')
<!-- Breadcrumb -->
<div class="breadcrumb">
    <a href="{{ route('dashboard') }}"><i class="fas fa-home"></i> Dashboard</a>
    <i class="fas fa-chevron-right"></i>
    <span>Kelola User</span>
</div>

<!-- Page Header -->
<div class="page-header">
    <h2>Kelola User</h2>
    <div class="page-header-actions">
        <a href="{{ route('admin.user.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah User Baru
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

<!-- Statistics -->
<div class="dashboard-grid" style="margin-bottom: 30px;">
    <div class="stat-card blue">
        <div class="stat-icon"><i class="fas fa-user-shield"></i></div>
        <div class="stat-title">Total Admin</div>
        <div class="stat-value">{{ $users->where('role', 'admin')->count() }}</div>
    </div>
    <div class="stat-card purple">
        <div class="stat-icon"><i class="fas fa-user-tie"></i></div>
        <div class="stat-title">Total Petugas</div>
        <div class="stat-value">{{ $users->where('role', 'petugas')->count() }}</div>
    </div>
    <div class="stat-card green">
        <div class="stat-icon"><i class="fas fa-user"></i></div>
        <div class="stat-title">Total Peminjam</div>
        <div class="stat-value">{{ $users->where('role', 'peminjam')->count() }}</div>
    </div>
</div>

<!-- User Table -->
@if($users->count() > 0)
    <div class="table-responsive">
        <table style="table-layout: fixed;">
            <thead>
                <tr>
                    <th style="width: 50px;">No</th>
                    <th>Nama</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th style="width: 150px; white-space: nowrap; overflow: hidden;">Role</th>
                    <th style="width: 120px;">Terdaftar</th>
                    <th style="width: 160px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $index => $user)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td><strong>{{ $user->name }}</strong></td>
                        <td>{{ $user->username }}</td>
                        <td>{{ $user->email }}</td>
                        <td style="text-align: center;">
                            @if($user->role === 'admin')
                                <span class="role-badge role-admin">
                                    <i class="fas fa-crown"></i>
                                    <span>Admin</span>
                                </span>
                            @elseif($user->role === 'petugas')
                                <span class="role-badge role-petugas">
                                    <i class="fas fa-briefcase"></i>
                                    <span>Petugas</span>
                                </span>
                            @else
                                <span class="role-badge role-peminjam">
                                    <i class="fas fa-user"></i>
                                    <span>Peminjam</span>
                                </span>
                            @endif
                        </td>
                        <td>{{ $user->created_at->format('d M Y') }}</td>
                        <td>
                            <div class="action-buttons" style="justify-content: center;">
                                <a href="{{ route('admin.user.edit', $user->id_user) }}" class="btn btn-edit">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <button type="button" class="btn btn-delete" onclick="openDeleteModal({{ $user->id_user }}, '{{ $user->name }}')">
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
        <div class="empty-state-icon"><i class="fas fa-inbox"></i></div>
        <div class="empty-state-title">Belum ada user terdaftar</div>
        <div class="empty-state-text">Mulai dengan menambahkan user baru</div>
    </div>
@endif

<!-- Delete Modal -->
<div id="deleteModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 2000; align-items: center; justify-content: center;">
    <div style="background: white; border-radius: 12px; padding: 30px; max-width: 400px; width: 90%; box-shadow: 0 20px 60px rgba(0,0,0,0.3);">
        <div style="font-size: 18px; font-weight: 700; color: #1f2937; margin-bottom: 12px;">
            <i class="fas fa-exclamation-triangle" style="color: #ef4444; margin-right: 8px;"></i> Konfirmasi Penghapusan
        </div>
        <div style="color: #4b5563; margin-bottom: 24px;">
            Apakah Anda yakin ingin menghapus user <strong id="userName"></strong>?<br>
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
    #deleteModal {
        display: none !important;
    }
    
    #deleteModal.show {
        display: flex !important;
    }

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

    /* Role badge styles */
    .role-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 6px 14px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
        min-width: 110px;
        justify-content: center;
    }

    .role-badge i { font-size: 14px; }

    .role-admin { background: #fee2e2; color: #991b1b; }
    .role-petugas { background: #dbeafe; color: #0c2340; }
    .role-peminjam { background: #f0fdf4; color: #15803d; }
</style>

<script>
    function openDeleteModal(userId, userName) {
        document.getElementById('userName').textContent = userName;
        document.getElementById('deleteForm').action = '{{ route("admin.user.destroy", ":id") }}'.replace(':id', userId);
        document.getElementById('deleteModal').classList.add('show');
    }

    function closeDeleteModal() {
        document.getElementById('deleteModal').classList.remove('show');
    }

    // Close modal when clicking outside
    document.getElementById('deleteModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeDeleteModal();
        }
    });
</script>
@endsection