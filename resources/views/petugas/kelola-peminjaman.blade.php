<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Peminjaman - Aplikasi Peminjaman Alat</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f7fa;
            color: #2d3748;
        }

        .header {
            background: white;
            padding: 1.2rem 2rem;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .header-title {
            font-size: 1.3rem;
            font-weight: 700;
            color: #1f2937;
        }

        .user-section {
            display: flex;
            align-items: center;
            gap: 1.5rem;
            margin-left: auto;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 16px;
        }

        .user-info {
            display: flex;
            flex-direction: column;
        }

        .user-name {
            font-weight: 600;
            font-size: 14px;
            color: #1f2937;
        }

        .user-role {
            font-size: 12px;
            color: #6b7280;
        }

        .logout-btn {
            background: #ef4444;
            color: white;
            border: none;
            padding: 0.6rem 1.2rem;
            border-radius: 6px;
            font-weight: 600;
            font-size: 0.85rem;
            cursor: pointer;
            transition: background 0.2s;
        }

        .logout-btn:hover {
            background: #dc2626;
        }

        /* Main content */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }

        .breadcrumb {
            font-size: 0.9rem;
            color: #6b7280;
            margin-bottom: 1.5rem;
        }

        .breadcrumb a {
            color: #667eea;
            text-decoration: none;
        }

        .breadcrumb a:hover {
            text-decoration: underline;
        }

        .breadcrumb i {
            margin: 0 0.5rem;
            font-size: 0.8rem;
        }

        .page-header {
            margin-bottom: 2rem;
        }

        .page-header h2 {
            font-size: 1.6rem;
            font-weight: 700;
            color: #1f2937;
        }

        .alert {
            padding: 1rem;
            border-radius: 4px;
            margin-bottom: 1.5rem;
            display: flex;
            gap: 0.75rem;
            align-items: flex-start;
            background: #d1fae5;
            color: #065f46;
            border-left: 4px solid #10b981;
        }

        .section {
            margin-bottom: 2rem;
        }

        .section-title {
            background: white;
            color: #374151;
            padding: 1rem;
            border-bottom: 1px solid #e2e8f0;
            font-size: 1rem;
            font-weight: 600;
            margin-bottom: 0;
        }

        .table-responsive {
            background: white;
            border-radius: 4px;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .table-clean table {
            width: 100%;
            border-collapse: collapse;
        }

        .table-clean th,
        .table-clean td {
            padding: 10px 12px;
            border-bottom: 1px solid #eef2f2;
            vertical-align: middle;
        }

        .table-clean th {
            background: #f8fafc;
            color: #374151;
            font-weight: 600;
            font-size: 13px;
            text-align: left;
        }

        .table-clean tbody tr:hover {
            background: #f9fafb;
        }

        .table-clean tbody tr:last-child td {
            border-bottom: none;
        }

        .action-buttons {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .btn {
            padding: 0.4rem 0.8rem;
            border: none;
            border-radius: 4px;
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }

        .btn-primary {
            background: #667eea;
            color: white;
        }

        .btn-primary:hover {
            background: #5568d3;
        }

        .empty-state {
            background: white;
            border-radius: 4px;
            padding: 3rem 2rem;
            text-align: center;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .empty-state-icon {
            font-size: 2.5rem;
            color: #cbd5e0;
            margin-bottom: 0.75rem;
        }

        .empty-state-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 0.4rem;
        }

        .empty-state-text {
            color: #718096;
            font-size: 0.95rem;
        }

        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                gap: 1rem;
                align-items: flex-start;
            }

            .page-header h2 {
                font-size: 1.4rem;
            }

            .container {
                padding: 1rem;
            }

            .action-buttons {
                flex-direction: column;
            }

            .table-clean th,
            .table-clean td {
                padding: 8px;
                font-size: 0.9rem;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <div class="header-title">Kelola Peminjaman</div>
        <div class="user-section">
            <div class="user-profile">
                @php
                    $__av_name = auth()->user()->name ?? 'U';
                    $__av_palette = ['#EF4444','#F97316','#F59E0B','#EAB308','#84CC16','#10B981','#06B6D4','#3B82F6','#6366F1','#8B5CF6','#EC4899','#F43F5E'];
                    $__av_idx = abs(crc32($__av_name)) % count($__av_palette);
                    $__av_color = $__av_palette[$__av_idx];
                @endphp
                <div class="user-avatar" style="background: {{ $__av_color }};">{{ strtoupper(substr($__av_name, 0, 1)) }}</div>
                <div class="user-info">
                    <span class="user-name">{{ auth()->user()->name }}</span>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                @csrf
                <button type="submit" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </form>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container">
        <!-- Breadcrumb -->
        <div class="breadcrumb">
            <a href="{{ route('petugas.dashboard') }}"><i class="fas fa-home"></i> Dashboard</a>
            <i class="fas fa-chevron-right"></i>
            <span>Kelola Peminjaman</span>
        </div>

        <!-- Page Header -->
        <div class="page-header">
            <h2>Kelola Peminjaman</h2>
        </div>

        @if ($message = Session::get('success'))
            <div class="alert">
                <i class="fas fa-check-circle"></i> {{ $message }}
            </div>
        @endif

        <!-- Section: Peminjaman Menunggu Persetujuan -->
        <div class="section">
            <div class="section-title">Peminjaman Menunggu Persetujuan</div>
            
            @if($peminjamanPending->count() > 0)
                <div class="table-responsive table-clean">
                    <table>
                        <thead>
                            <tr>
                                <th style="width: 50px;">No</th>
                                <th>ID Peminjaman</th>
                                <th>Nama Peminjam</th>
                                <th>Email</th>
                                <th>No. Telepon</th>
                                <th>Tgl Permintaan</th>
                                <th style="width: 120px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($peminjamanPending as $key => $item)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td><strong>#{{ $item->id_peminjaman }}</strong></td>
                                    <td><strong>{{ $item->user->name }}</strong></td>
                                    <td>{{ $item->email }}</td>
                                    <td>{{ $item->phone }}</td>
                                    <td>{{ $item->created_at ? $item->created_at->format('d/m/Y H:i') : '-' }}</td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="{{ route('petugas.peminjaman.form-approval', $item->id_peminjaman) }}" class="btn btn-primary" style="display: inline-block;">Setujui</a>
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
                    <div class="empty-state-title">Belum ada peminjaman menunggu</div>
                    <div class="empty-state-text">Tidak ada permintaan pesetujuan peminjaman saat ini</div>
                </div>
            @endif
        </div>

        <!-- Section: Peminjaman yang Disetujui -->
        <div class="section">
            <div class="section-title">Peminjaman yang Disetujui (Sedang Dipinjam)</div>
            
            @if($peminjamanDipinjam->count() > 0)
                <div class="table-responsive table-clean">
                    <table>
                        <thead>
                            <tr>
                                <th style="width: 50px;">No</th>
                                <th>ID Peminjaman</th>
                                <th>Nama Peminjam</th>
                                <th>Alat (Qty)</th>
                                <th style="width: 110px;">Tgl Disetujui</th>
                                <th style="width: 110px;">Tgl Pengembalian</th>
                                <th>Petugas</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($peminjamanDipinjam as $key => $item)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td><strong>#{{ $item->id_peminjaman }}</strong></td>
                                    <td><strong>{{ $item->user->name }}</strong></td>
                                    <td>
                                        @foreach($item->alat as $detail)
                                            <div>{{ $detail->alat->nama_alat }} ({{ $detail->qty }})</div>
                                        @endforeach
                                    </td>
                                    <td>{{ $item->tgl_disetujui ? \Carbon\Carbon::parse($item->tgl_disetujui)->format('d/m/Y') : '-' }}</td>
                                    <td>{{ $item->tgl_pengembalian ? \Carbon\Carbon::parse($item->tgl_pengembalian)->format('d/m/Y') : '-' }}</td>
                                    <td>{{ $item->petugas ? $item->petugas->name : '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="empty-state">
                    <div class="empty-state-icon"><i class="fas fa-inbox"></i></div>
                    <div class="empty-state-title">Belum ada peminjaman disetujui</div>
                    <div class="empty-state-text">Tidak ada peminjaman yang sedang dipinjam</div>
                </div>
            @endif
        </div>

        <!-- Section: Peminjaman yang Ditolak -->
        <div class="section">
            <div class="section-title">Peminjaman yang Ditolak</div>
            
            @if($peminjamanDitolak->count() > 0)
                <div class="table-responsive table-clean">
                    <table>
                        <thead>
                            <tr>
                                <th style="width: 50px;">No</th>
                                <th>ID Peminjaman</th>
                                <th>Nama Peminjam</th>
                                <th>Alat (Qty)</th>
                                <th style="width: 140px;">Tgl Penolakan</th>
                                <th>Petugas</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($peminjamanDitolak as $key => $item)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td><strong>#{{ $item->id_peminjaman }}</strong></td>
                                    <td><strong>{{ $item->user->name }}</strong></td>
                                    <td>
                                        @foreach($item->alat as $detail)
                                            <div>{{ $detail->alat->nama_alat }} ({{ $detail->qty }})</div>
                                        @endforeach
                                    </td>
                                    <td>{{ $item->updated_at ? $item->updated_at->format('d/m/Y H:i') : '-' }}</td>
                                    <td>{{ $item->petugas ? $item->petugas->name : '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="empty-state">
                    <div class="empty-state-icon"><i class="fas fa-inbox"></i></div>
                    <div class="empty-state-title">Belum ada peminjaman ditolak</div>
                    <div class="empty-state-text">Tidak ada peminjaman yang ditolak</div>
                </div>
            @endif
        </div>
    </div>
</body>
</html>
