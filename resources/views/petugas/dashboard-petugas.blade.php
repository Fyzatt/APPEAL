<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Petugas - Aplikasi Peminjaman Alat</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: white;
            color: #1f2937;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            padding-top: 80px;
        }

        /* Header dengan user info */
        .header {
            background: white;
            padding: 1.2rem 2rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 999;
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
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 0.85rem;
        }

        .logout-btn:hover {
            background: #dc2626;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
        }

        /* Main content */
        .container {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }

        .dashboard-content {
            text-align: center;
            color: #1f2937;
            margin-bottom: 3rem;
        }

        .dashboard-content h1 {
            font-size: 3rem;
            margin-bottom: 0.5rem;
            text-shadow: none;
        }

        .dashboard-content p {
            font-size: 1.2rem;
            opacity: 0.95;
        }

        /* Cards container */
        .cards-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 2rem;
            max-width: 800px;
            width: 100%;
        }

        .card {
            background: white;
            border-radius: 12px;
            padding: 2rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            text-decoration: none;
            color: inherit;
            transition: all 0.3s ease;
            cursor: pointer;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
        }

        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.3);
        }

        .card-icon {
            font-size: 3.5rem;
            margin-bottom: 1rem;
            width: 80px;
            height: 80px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-left: auto;
            margin-right: auto;
        }

        .card-1 .card-icon {
            background: linear-gradient(135deg, #FCD34D 0%, #F59E0B 100%);
            color: white;
        }

        .card-2 .card-icon {
            background: linear-gradient(135deg, #FCD34D 0%, #F59E0B 100%);
            color: white;
        }

        .card-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 0.5rem;
        }

        .card-description {
            font-size: 1rem;
            color: #6b7280;
            margin-bottom: 1.5rem;
            line-height: 1.6;
        }

        .card-footer {
            margin-top: auto;
            color: #F59E0B;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .card-footer i {
            transition: transform 0.3s ease;
        }

        .card:hover .card-footer i {
            transform: translateX(5px);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                gap: 1rem;
                text-align: center;
            }

            .user-section {
                width: 100%;
                justify-content: center;
            }

            .dashboard-content h1 {
                font-size: 2rem;
            }

            .dashboard-content p {
                font-size: 1rem;
            }

            .cards-container {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <div class="header-title">
            <i class="fas fa-tools"></i> Aplikasi Peminjaman Alat
        </div>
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
        <div>
            <div class="dashboard-content">
                <h1>👋 Selamat Datang, {{ auth()->user()->name }}</h1>
                <p>Pilih menu di bawah untuk mengelola peminjaman alat</p>
            </div>

            <div class="cards-container">
                <!-- Card 1: Kelola Peminjaman -->
                <a href="{{ route('petugas.approval') }}" class="card card-1">
                    <div class="card-icon">
                        <i class="fas fa-clipboard-list"></i>
                    </div>
                    <div class="card-title">Kelola Peminjaman</div>
                    <div class="card-description">
                        Lihat dan setujui/tolak permintaan peminjaman dari peminjam
                    </div>
                    <div class="card-footer">
                        Buka halaman <i class="fas fa-arrow-right"></i>
                    </div>
                </a>

                <!-- Card 2: Pantau Pengembalian -->
                <a href="{{ route('petugas.monitor-pengembalian') }}" class="card card-2">
                    <div class="card-icon">
                        <i class="fas fa-history"></i>
                    </div>
                    <div class="card-title">Pantau Pengembalian</div>
                    <div class="card-description">
                        Monitor pengembalian alat dan cek ketepatan waktu peminjam
                    </div>
                    <div class="card-footer">
                        Buka halaman <i class="fas fa-arrow-right"></i>
                    </div>
                </a>
            </div>
        </div>
    </div>
</body>
</html>
