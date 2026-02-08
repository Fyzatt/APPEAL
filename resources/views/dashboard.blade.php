<!-- Deklarasi tipe dokumen HTML5 -->
<!DOCTYPE html>
<!-- Tag html dengan bahasa Indonesia -->
<html lang="id">
<head>
    <!-- Mengatur karakter set ke UTF-8 untuk mendukung berbagai bahasa -->
    <meta charset="UTF-8">
    <!-- Viewport meta untuk responsive design yang sesuai dengan ukuran layar device -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Judul halaman yang ditampilkan di tab browser -->
    <title>Dashboard - Sistem Peminjaman Alat</title>
    <!-- Link ke file CSS eksternal untuk styling halaman -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f8fafc;
            color: #1f2937;
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 260px;
            height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 20px;
            overflow-y: auto;
            z-index: 1000;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            margin-bottom: 40px;
            color: white;
            text-decoration: none;
        }

        .sidebar-brand i {
            font-size: 32px;
            margin-right: 12px;
        }

        .sidebar-brand-text {
            display: flex;
            flex-direction: column;
        }

        .sidebar-brand-text h2 {
            font-size: 18px;
            font-weight: 700;
            margin: 0;
        }

        .sidebar-brand-text p {
            font-size: 11px;
            opacity: 0.8;
            margin: 0;
        }

        .sidebar-menu {
            list-style: none;
        }

        .sidebar-menu-item {
            margin-bottom: 8px;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            padding: 12px 16px;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            border-radius: 8px;
            transition: all 0.3s ease;
            font-size: 14px;
        }

        .sidebar-link i {
            width: 20px;
            margin-right: 12px;
            text-align: center;
        }

        .sidebar-link:hover,
        .sidebar-link.active {
            background: rgba(255, 255, 255, 0.2);
            color: white;
        }

        /* Main Content */
        .main-wrapper {
            margin-left: 260px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            padding-top: 80px;
        }

        .topbar {
            position: fixed;
            top: 0;
            left: 260px;
            right: 0;
            background: white;
            padding: 20px 30px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 999;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 20px;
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

        .btn-logout {
            background: #ef4444;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 13px;
            transition: all 0.3s ease;
        }

        .btn-logout:hover {
            background: #dc2626;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
        }

        .content {
            flex: 1;
            padding: 30px;
        }

        /* Dashboard Grid */
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(290px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 24px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            border-left: 4px solid;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.12);
        }

        .stat-card.blue {
            border-left-color: #3b82f6;
        }

        .stat-card.purple {
            border-left-color: #8b5cf6;
        }

        .stat-card.green {
            border-left-color: #10b981;
        }

        .stat-card.cyan {
            border-left-color: #06b6d4;
        }

        .stat-card.orange {
            border-left-color: #f59e0b;
        }

        .stat-card.red {
            border-left-color: #ef4444;
        }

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

        .stat-card.blue .stat-icon {
            background: #eff6ff;
            color: #3b82f6;
        }

        .stat-card.purple .stat-icon {
            background: #faf5ff;
            color: #8b5cf6;
        }

        .stat-card.green .stat-icon {
            background: #f0fdf4;
            color: #10b981;
        }

        .stat-card.cyan .stat-icon {
            background: #f0f9fa;
            color: #06b6d4;
        }

        .stat-card.orange .stat-icon {
            background: #fffbf0;
            color: #f59e0b;
        }

        .stat-card.red .stat-icon {
            background: #fef2f2;
            color: #ef4444;
        }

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
            margin-bottom: 4px;
        }

        .stat-change {
            font-size: 12px;
            color: #6b7280;
        }

        /* Activity Section */
        .activity-section {
            background: white;
            padding: 24px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        .activity-title {
            font-size: 18px;
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 20px;
        }

        .activity-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
            max-height: 400px;
            overflow-y: auto;
        }

        .activity-item {
            display: flex;
            gap: 12px;
            padding: 12px;
            background: #f9fafb;
            border-radius: 8px;
            border-left: 3px solid #3b82f6;
            transition: all 0.3s ease;
        }

        .activity-item:hover {
            background: #f3f4f6;
        }

        .activity-icon {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: #dbeafe;
            color: #3b82f6;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
        }

        .activity-content h4 {
            font-size: 13px;
            font-weight: 600;
            color: #1f2937;
            margin: 0 0 4px 0;
        }

        .activity-content p {
            font-size: 12px;
            color: #6b7280;
            margin: 0;
        }

        .activity-time {
            font-size: 11px;
            color: #9ca3af;
            display: block;
            margin-top: 4px;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .sidebar {
                width: 200px;
            }

            .main-wrapper {
                margin-left: 200px;
            }

            .topbar {
                left: 200px;
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                width: 260px;
                transition: transform 0.3s ease;
            }

            .sidebar.active {
                transform: translateX(0);
            }

            .main-wrapper {
                margin-left: 0;
            }

            .topbar {
                left: 0;
                padding: 15px 20px;
            }

            .content {
                padding: 20px;
            }

            .dashboard-grid {
                grid-template-columns: 1fr;
            }
        }

        /* Scrollbar */
        .activity-list::-webkit-scrollbar {
            width: 6px;
        }

        .activity-list::-webkit-scrollbar-track {
            background: #f1f5f9;
            border-radius: 3px;
        }

        .activity-list::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 3px;
        }

        .activity-list::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        .sidebar::-webkit-scrollbar {
            width: 6px;
        }

        .sidebar::-webkit-scrollbar-track {
            background: transparent;
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.3);
            border-radius: 3px;
        }

        .sidebar::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.5);
        }

        /* Breadcrumb */
        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 24px;
            font-size: 13px;
            color: #6b7280;
        }

        .breadcrumb a {
            color: #3b82f6;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .breadcrumb a:hover {
            color: #2563eb;
        }

        .breadcrumb i {
            font-size: 10px;
        }

        /* Page Header */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #e5e7eb;
        }

        .page-header h2 {
            font-size: 28px;
            font-weight: 700;
            color: #1f2937;
            margin: 0;
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <aside class="sidebar">
        <a href="{{ route('dashboard') }}" class="sidebar-brand">
            <i class="fas fa-cubes"></i>
            <div class="sidebar-brand-text">
                <h2>Peminjaman</h2>
                <p>Dashboard</p>
            </div>
        </a>

        <ul class="sidebar-menu">
            <li class="sidebar-menu-item">
                <a href="{{ route('dashboard') }}" class="sidebar-link active">
                    <i class="fas fa-home"></i> Dashboard
                </a>
            </li>

            @if(optional(auth()->user())->role === 'peminjam')
                <li style="margin-top: 20px; padding: 10px 0; font-size: 11px; color: rgba(255,255,255,0.6); font-weight: 600; text-transform: uppercase;">Alat</li>
                <li class="sidebar-menu-item">
                    <a href="{{ route('alat.kategori') }}" class="sidebar-link">
                        <i class="fas fa-list"></i> Daftar Alat
                    </a>
                </li>
                <li class="sidebar-menu-item">
                    <a href="{{ route('peminjaman.index') }}" class="sidebar-link">
                        <i class="fas fa-history"></i> Riwayat Peminjaman
                    </a>
                </li>
            @elseif(optional(auth()->user())->role === 'petugas')
                <li style="margin-top: 20px; padding: 10px 0; font-size: 11px; color: rgba(255,255,255,0.6); font-weight: 600; text-transform: uppercase;">Manajemen</li>
                <li class="sidebar-menu-item">
                    <a href="{{ route('petugas.dashboard') }}" class="sidebar-link">
                        <i class="fas fa-clipboard-check"></i> Persetujuan
                    </a>
                </li>
            @elseif(optional(auth()->user())->role === 'admin')
                <li style="margin-top: 20px; padding: 10px 0; font-size: 11px; color: rgba(255,255,255,0.6); font-weight: 600; text-transform: uppercase;">Manajemen Data</li>
                <li class="sidebar-menu-item">
                    <a href="{{ route('admin.user.index') }}" class="sidebar-link">
                        <i class="fas fa-users"></i> Kelola User
                    </a>
                </li>
                <li class="sidebar-menu-item">
                    <a href="{{ route('admin.kategori.index') }}" class="sidebar-link">
                        <i class="fas fa-folder"></i> Kelola Kategori & Alat
                    </a>
                </li>
                
                <li style="margin-top: 20px; padding: 10px 0; font-size: 11px; color: rgba(255,255,255,0.6); font-weight: 600; text-transform: uppercase;">Transaksi</li>
                <li class="sidebar-menu-item">
                    <a href="{{ route('admin.peminjaman.index') }}" class="sidebar-link">
                        <i class="fas fa-handshake"></i> Kelola Peminjaman
                    </a>
                </li>
                <li class="sidebar-menu-item">
                    <a href="{{ route('admin.pengembalian.index') }}" class="sidebar-link">
                        <i class="fas fa-undo"></i> Kelola Pengembalian
                    </a>
                </li>
            @endif
        </ul>
    </aside>

    <!-- Main Wrapper -->
    <div class="main-wrapper">
        <!-- Topbar -->
        <div class="topbar">
            <div class="topbar-right">
                <div class="user-profile">
                    @php
                        $__av_name = optional(auth()->user())->name ?? 'U';
                        $__av_palette = ['#EF4444','#F97316','#F59E0B','#EAB308','#84CC16','#10B981','#06B6D4','#3B82F6','#6366F1','#8B5CF6','#EC4899','#F43F5E'];
                        $__av_idx = abs(crc32($__av_name)) % count($__av_palette);
                        $__av_color = $__av_palette[$__av_idx];
                    @endphp
                    <div class="user-avatar" style="background: {{ $__av_color }};">
                        {{ strtoupper(substr($__av_name, 0, 1)) }}
                    </div>
                    <div class="user-info">
                        <span class="user-name">{{ optional(auth()->user())->name ?? 'Guest' }}</span>
                        <span class="user-role">{{ optional(auth()->user())->role ?? '-' }}</span>
                    </div>
                </div>
                <form method="POST" action="/logout" style="margin: 0;">
                    @csrf
                    <button type="submit" class="btn-logout">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </button>
                </form>
            </div>
        </div>

        <!-- Content -->
        <div class="content">
            <!-- Breadcrumb -->
            <div class="breadcrumb">
                <i class="fas fa-home"></i>
                <span>Dashboard</span>
            </div>

            <!-- Page Header -->
            <div class="page-header">
                <h2>Dashboard</h2>
            </div>

            <!-- Stats Cards -->
            <div class="dashboard-grid">
                <div class="stat-card blue">
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-title">Total Pengguna</div>
                    <div class="stat-value">{{ $totalUsers ?? 0 }}</div>
                    <div class="stat-change">
                        <i class="fas fa-arrow-up"></i> Pengguna terdaftar
                    </div>
                </div>

                <div class="stat-card purple">
                    <div class="stat-icon">
                        <i class="fas fa-box"></i>
                    </div>
                    <div class="stat-title">Total Alat</div>
                    <div class="stat-value">{{ $totalAlat ?? 0 }}</div>
                    <div class="stat-change">
                        <i class="fas fa-arrow-up"></i> Stok alat tersedia
                    </div>
                </div>

                <div class="stat-card green">
                    <div class="stat-icon">
                        <i class="fas fa-hand-holding-heart"></i>
                    </div>
                    <div class="stat-title">Sedang Dipinjam</div>
                    <div class="stat-value">{{ $alatDipinjam ?? 0 }}</div>
                    <div class="stat-change">
                        <i class="fas fa-arrow-up"></i> Peminjaman aktif
                    </div>
                </div>

                <div class="stat-card cyan">
                    <div class="stat-icon">
                        <i class="fas fa-hourglass-half"></i>
                    </div>
                    <div class="stat-title">Menunggu Persetujuan</div>
                    <div class="stat-value">{{ $alatPending ?? 0 }}</div>
                    <div class="stat-change">
                        <i class="fas fa-arrow-up"></i> Menunggu disetujui
                    </div>
                </div>

                <div class="stat-card orange">
                    <div class="stat-icon">
                        <i class="fas fa-undo"></i>
                    </div>
                    <div class="stat-title">Dikembalikan</div>
                    <div class="stat-value">{{ $alatDikembalikan ?? 0 }}</div>
                    <div class="stat-change">
                        <i class="fas fa-arrow-up"></i> Total pengembalian
                    </div>
                </div>

                <div class="stat-card red">
                    <div class="stat-icon">
                        <i class="fas fa-times-circle"></i>
                    </div>
                    <div class="stat-title">Ditolak</div>
                    <div class="stat-value">{{ $alatDitolak ?? 0 }}</div>
                    <div class="stat-change">
                        <i class="fas fa-arrow-up"></i> Permintaan ditolak
                    </div>
                </div>
            </div>

            <!-- Activity Section -->
            @if(optional(auth()->user())->role === 'admin')
                <div class="activity-section">
                    <div class="activity-title">
                        <i class="fas fa-bell" style="color: #3b82f6; margin-right: 8px;"></i> Log Aktivitas Terbaru
                    </div>
                    <div class="activity-list">
                        @if(isset($logs) && $logs->count() > 0)
                            @foreach($logs as $log)
                                <div class="activity-item">
                                    <div class="activity-icon">
                                        @if(strpos($log->aktivitas, 'ditolak') !== false)
                                            <i class="fas fa-times"></i>
                                        @elseif(strpos($log->aktivitas, 'disetujui') !== false)
                                            <i class="fas fa-check"></i>
                                        @elseif(strpos($log->aktivitas, 'kembali') !== false)
                                            <i class="fas fa-undo"></i>
                                        @else
                                            <i class="fas fa-info"></i>
                                        @endif
                                    </div>
                                    <div class="activity-content">
                                        <h4>{{ optional($log->user)->name ?? 'Sistem' }}</h4>
                                        <p>{{ $log->aktivitas }}</p>
                                        <span class="activity-time">{{ \Carbon\Carbon::parse($log->waktu)->diffForHumans() }} — {{ \Carbon\Carbon::parse($log->waktu)->format('d/m/Y H:i') }}</span>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="activity-item">
                                <div class="activity-content">
                                    <p style="color: #9ca3af;">Belum ada aktivitas tercatat.</p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>

