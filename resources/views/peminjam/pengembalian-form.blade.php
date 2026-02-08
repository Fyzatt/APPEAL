<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengembalian Alat - Peminjam</title>
    <link rel="stylesheet" href="{{ asset('dashboard.css') }}">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%);
            color: #1f2937;
            padding-top: 73px;
        }

        .container {
            max-width: 900px;
            margin: 2rem auto;
            padding: 2rem;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .header h1 {
            font-size: 2rem;
            color: #3b82f6;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-back {
            padding: 0.6rem 1.2rem;
            background: white;
            color: #3b82f6;
            text-decoration: none;
            border-radius: 6px;
            border: 2px solid #3b82f6;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .btn-back:hover {
            background: #3b82f6;
            color: white;
        }

        .card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
            overflow: hidden;
        }

        .card-header {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            color: white;
            padding: 1.5rem;
            font-size: 1.3rem;
            font-weight: 700;
        }

        .card-body {
            padding: 2rem;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .info-item {
            background: #f9fafb;
            padding: 1.5rem;
            border-radius: 8px;
            border-left: 4px solid #3b82f6;
        }

        .info-label {
            font-size: 0.85rem;
            color: #6b7280;
            font-weight: 600;
            text-transform: uppercase;
            margin-bottom: 0.5rem;
        }

        .info-value {
            font-size: 1.1rem;
            color: #1f2937;
            font-weight: 700;
        }

        .section-title {
            font-size: 1.3rem;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            border-bottom: 2px solid #e5e7eb;
            padding-bottom: 1rem;
        }

        .alat-list {
            display: grid;
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .alat-item {
            background: #f9fafb;
            padding: 1.5rem;
            border-radius: 8px;
            border-left: 4px solid #3b82f6;
            display: grid;
            grid-template-columns: 1fr auto;
            align-items: center;
            gap: 1rem;
        }

        .alat-info {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .alat-nama {
            font-weight: 700;
            font-size: 1.1rem;
            color: #1f2937;
        }

        .alat-kategori {
            font-size: 0.9rem;
            color: #6b7280;
        }

        .alat-qty {
            background: #dbeafe;
            color: #1e40af;
            padding: 0.4rem 0.8rem;
            border-radius: 6px;
            font-weight: 600;
            font-size: 0.95rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #1f2937;
        }

        .form-group textarea {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-family: inherit;
            font-size: 1rem;
            resize: vertical;
            min-height: 100px;
        }

        .form-group textarea:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .button-group {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
            margin-top: 2rem;
        }

        .btn {
            padding: 1rem;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-submit {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            color: white;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
        }

        .btn-cancel {
            background: #f3f4f6;
            color: #6b7280;
            border: 2px solid #d1d5db;
        }

        .btn-cancel:hover {
            background: #e5e7eb;
        }

        .alert {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
        }

        .alert-info {
            background: #dbeafe;
            color: #1e40af;
            border-left: 4px solid #3b82f6;
        }

        .alert-warning {
            background: #fef3c7;
            color: #92400e;
            border-left: 4px solid #f59e0b;
        }

        .alert-danger {
            background: #fee2e2;
            color: #991b1b;
            border-left: 4px solid #dc2626;
        }

        .status-badge {
            display: inline-block;
            padding: 0.4rem 0.8rem;
            border-radius: 6px;
            font-weight: 600;
            font-size: 0.9rem;
        }

        .status-dipinjam {
            background: #dcfce7;
            color: #166534;
        }

        .summary-box {
            background: #f0f9ff;
            border: 2px solid #0ea5e9;
            border-radius: 8px;
            padding: 1.5rem;
            margin-bottom: 2rem;
        }

        .summary-title {
            font-weight: 700;
            color: #0369a1;
            margin-bottom: 1rem;
        }

        .summary-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.75rem;
            color: #1f2937;
        }

        .summary-label {
            color: #6b7280;
        }

        .summary-value {
            font-weight: 600;
        }
    </style>
</head>
<body>
    <!-- Navbar/Header utama -->
    <nav class="navbar">
        <div class="navbar-container">
            <!-- Logo/Brand -->
            <div class="navbar-brand">
                <a href="{{ route('dashboard') }}" style="text-decoration: none; color: inherit;">
                    <h1>Aplikasi Peminjaman Alat</h1>
                </a>
            </div>
            
            <!-- Navbar menu -->
            <div class="navbar-menu">
                <a href="{{ route('dashboard') }}" class="nav-link">Dashboard</a>
                <a href="{{ route('alat.kategori') }}" class="nav-link">Daftar Alat</a>
                <a href="{{ route('peminjaman.index') }}" class="nav-link active">Riwayat Peminjaman</a>
            </div>
            
            <!-- User info dan logout -->
            <div class="navbar-user">
                <div class="user-info">
                    @php
                        $__av_name = auth()->user()->name ?? 'U';
                        $__av_palette = ['#EF4444','#F97316','#F59E0B','#EAB308','#84CC16','#10B981','#06B6D4','#3B82F6','#6366F1','#8B5CF6','#EC4899','#F43F5E'];
                        $__av_idx = abs(crc32($__av_name)) % count($__av_palette);
                        $__av_color = $__av_palette[$__av_idx];
                    @endphp
                    <div class="user-avatar" style="background: {{ $__av_color }};">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <span class="user-name">{{ auth()->user()->name }}</span>
                </div>
                
                <form method="POST" action="/logout" class="logout-form">
                    @csrf
                    <button type="submit" class="logout-button">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container">
        @if ($message = Session::get('error'))
            <div class="alert alert-warning">
                {{ $message }}
            </div>
        @endif

        <div class="header">
            <h1>📦 Pengembalian Alat</h1>
            <a href="{{ route('peminjaman.index') }}" class="btn-back">← Kembali</a>
        </div>

        <div class="alert alert-info">
            ℹ️ Silakan periksa kembali semua alat yang akan Anda kembalikan sebelum melakukan submission
        </div>

        <!-- Info Peminjaman -->
        <div class="card">
            <div class="card-header">
                📋 Informasi Peminjaman
            </div>
            <div class="card-body">
                <div class="info-grid">
                    <div class="info-item">
                        <div class="info-label">ID Peminjaman</div>
                        <div class="info-value">#{{ $peminjaman->id_peminjaman }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Nama Peminjam</div>
                        <div class="info-value">{{ $peminjaman->user->name }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Tanggal Disetujui</div>
                        <div class="info-value">{{ $peminjaman->tgl_disetujui ? \Carbon\Carbon::parse($peminjaman->tgl_disetujui)->format('d/m/Y') : '-' }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Tanggal Pengembalian Rencana</div>
                        <div class="info-value">{{ $peminjaman->tgl_pengembalian ? \Carbon\Carbon::parse($peminjaman->tgl_pengembalian)->format('d/m/Y') : '-' }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Status</div>
                        <div class="info-value">
                            <span class="status-badge status-dipinjam">{{ ucfirst($peminjaman->status) }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Info Denda (Jika Terlambat) -->
        @php
            $tgl_kembali = now()->toDateString();
            $hari_terlambat = \App\Helpers\DendaHelper::hitungHariTerlambat($tgl_kembali, $peminjaman->tgl_pengembalian);
            $total_denda = \App\Helpers\DendaHelper::hitungTotalDenda($hari_terlambat);
        @endphp

        @if($hari_terlambat > 0)
            <div class="alert alert-danger" style="background: #fee2e2; border-left: 4px solid #dc2626; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem;">
                <div style="color: #991b1b; font-weight: 600; display: flex; align-items: center; gap: 0.5rem;">
                    <i class="fas fa-exclamation-triangle"></i> Perhatian: Keterlambatan Pengembalian
                </div>
                <div style="color: #7f1d1d; margin-top: 0.5rem; font-size: 0.95rem;">
                    Anda terlambat mengembalikan alat selama <strong>{{ $hari_terlambat }} hari</strong>. 
                    Denda keterlambatan adalah <strong>{{ \App\Helpers\DendaHelper::formatDenda($total_denda) }}</strong> 
                    (Rp 4.000 per hari).
                </div>
            </div>
        @endif

        <!-- Daftar Alat yang Dipinjam -->
        <div class="card">
            <div class="card-header">
                📦 Alat yang Sedang Dipinjam
            </div>
            <div class="card-body">
                <div class="alat-list">
                    @forelse($peminjaman->alat as $detail)
                        <div class="alat-item">
                            <div class="alat-info">
                                <div class="alat-nama">{{ $detail->alat->nama_alat }}</div>
                                <div class="alat-kategori">Kategori: {{ $detail->alat->kategori->nama_kategori ?? 'N/A' }}</div>
                            </div>
                            <div class="alat-qty">Qty: {{ $detail->qty }}</div>
                        </div>
                    @empty
                        <div class="alert alert-warning">
                            ⚠️ Tidak ada alat yang ditampilkan
                        </div>
                    @endforelse
                </div>

                <div class="summary-box">
                    <div class="summary-title">📊 Ringkasan Pengembalian</div>
                    <div class="summary-item">
                        <span class="summary-label">Total Item Alat:</span>
                        <span class="summary-value">{{ $peminjaman->alat->count() }} item</span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">Total Qty:</span>
                        <span class="summary-value">{{ $peminjaman->alat->sum('qty') }} unit</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Pengembalian -->
        <div class="card">
            <div class="card-header">
                ✅ Form Pengembalian
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('peminjaman.process-pengembalian', $peminjaman->id_peminjaman) }}" id="pengembalianForm">
                    @csrf

                    <!-- Catatan dihapus sesuai permintaan -->

                    <div class="alert alert-info">
                        ℹ️ Dengan mensubmit form ini, Anda menyatakan bahwa semua alat di atas telah dikembalikan dan siap untuk diverifikasi oleh petugas.
                    </div>

                    <div class="button-group">
                        <button type="submit" class="btn btn-submit">✅ Konfirmasi Pengembalian</button>
                        <a href="{{ route('peminjaman.index') }}" class="btn btn-cancel" style="display: flex; align-items: center; justify-content: center;">❌ Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="{{ asset('navbar.js') }}"></script>
    <script>
        // Form confirmation
        document.getElementById('pengembalianForm').addEventListener('submit', function(e) {
            if (!confirm('Apakah Anda yakin ingin mengembalikan semua alat ini?')) {
                e.preventDefault();
            }
        });
    </script>
</body>
</html>
