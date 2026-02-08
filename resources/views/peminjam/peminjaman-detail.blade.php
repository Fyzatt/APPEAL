<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Peminjaman - Aplikasi Peminjaman Alat</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
            padding-top: 80px;
        }

        /* Header Navbar */
        header {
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

        .header-content {
            max-width: 100%;
            margin: 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0;
            gap: 2rem;
            width: 100%;
        }

        .nav-left {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        .logo {
            font-size: 1.3rem;
            font-weight: 700;
            color: #1f2937;
            text-decoration: none;
        }

        .nav-simple {
            display: none;
            gap: 0;
            align-items: center;
        }

        .nav-simple a {
            color: #000;
            text-decoration: none;
            font-size: 0.95rem;
            font-weight: 700;
        }

        .nav-simple a:hover {
            color: #333;
        }

        .user-section {
            display: flex;
            align-items: center;
            gap: 1.5rem;
            margin-left: auto;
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

        .user-card {
            display: flex;
            align-items: center;
            gap: 12px;
            background: transparent;
            border-radius: 8px;
        }

        .user-info-vert {
            display: flex;
            flex-direction: column;
            line-height: 1.2;
        }

        .user-role {
            font-size: 12px;
            color: #6b7280;
            font-weight: 500;
        }

        .logout-red {
            background: #ef4444;
            color: #fff;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            transition: all 0.3s ease;
        }

        .logout-red:hover {
            background: #dc2626;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
        }

        .cart-icon {
            background: none;
            border: none;
            cursor: pointer;
            position: relative;
            padding: 0.5rem;
            color: #667eea;
            font-size: 1.3rem;
            display: flex;
            align-items: center;
            transition: all 0.3s ease;
        }

        .cart-icon:hover {
            color: #764ba2;
            transform: scale(1.1);
        }

        .cart-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: #ef4444;
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            font-weight: 700;
        }

        .cart-dropdown {
            position: absolute;
            top: 100%;
            right: 0;
            background: white;
            border: 1px solid #ddd;
            border-radius: 6px;
            min-width: 300px;
            max-height: 400px;
            overflow-y: auto;
            display: none;
            flex-direction: column;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
            z-index: 1000;
            margin-top: 10px;
        }

        .cart-dropdown.show {
            display: flex;
        }

        .cart-dropdown-header {
            padding: 1rem;
            border-bottom: 1px solid #ddd;
            font-weight: 600;
            background: #f8f9fa;
        }

        .cart-items {
            flex: 1;
            overflow-y: auto;
        }

        .cart-item {
            padding: 0.75rem 1rem;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .cart-item-name {
            flex: 1;
            font-size: 0.9rem;
        }

        .cart-item-qty {
            background: #f0f0f0;
            padding: 0.2rem 0.6rem;
            border-radius: 4px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .cart-empty {
            padding: 2rem 1rem;
            text-align: center;
            color: #999;
            font-size: 0.9rem;
        }

        .cart-actions {
            padding: 1rem;
            border-top: 1px solid #ddd;
            background: #f8f9fa;
        }

        .btn {
            display: inline-block;
            padding: 0.6rem 1.2rem;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
            width: 100%;
            text-align: center;
            border: none;
            cursor: pointer;
        }

        .btn-outline {
            background: white;
            color: #007bff;
            border: 1px solid #007bff;
        }

        .btn-outline:hover {
            background: #007bff;
            color: white;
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
            color: #10b981;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .breadcrumb-btn {
            padding: 0.6rem 1.2rem;
            background: white;
            color: #10b981;
            text-decoration: none;
            border-radius: 6px;
            border: 2px solid #10b981;
            transition: all 0.3s ease;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
        }

        .breadcrumb-btn:hover {
            background: #10b981;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
        }

        .detail-card {
            background: white;
            border-radius: 12px;
            padding: 2rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
        }

        .detail-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .detail-item {
            padding-bottom: 1rem;
            border-bottom: 1px solid #e5e7eb;
        }

        .detail-item:last-child {
            border-bottom: none;
        }

        .detail-label {
            font-size: 0.9rem;
            color: #6b7280;
            margin-bottom: 0.5rem;
            font-weight: 600;
        }

        .detail-value {
            font-size: 1.1rem;
            color: #1f2937;
            font-weight: 600;
        }

        .section-title {
            font-size: 1.3rem;
            color: #10b981;
            margin-top: 2rem;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .section-title:first-child {
            margin-top: 0;
        }

        .status-badge {
            display: inline-block;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.95rem;
            font-weight: 600;
        }

        .status-pending {
            background: #fef3c7;
            color: #92400e;
            border: 1px solid #fcd34d;
        }

        .status-dipinjam {
            background: #dbeafe;
            color: #1e40af;
            border: 1px solid #bfdbfe;
        }

        .status-ditolak {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .status-dikembalikan {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }

        .items-table thead {
            background: #f3f4f6;
        }

        .items-table th {
            padding: 0.75rem;
            text-align: left;
            font-weight: 600;
            color: #374151;
            border-bottom: 2px solid #e5e7eb;
        }

        .items-table td {
            padding: 0.75rem;
            border-bottom: 1px solid #e5e7eb;
        }

        .items-table tbody tr:last-child td {
            border-bottom: none;
        }

        .alert {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 2rem;
            border-left: 4px solid;
        }

        .alert-info {
            background: #dbeafe;
            border-color: #0284c7;
            color: #0c4a6e;
        }

        .alert-warning {
            background: #fef3c7;
            border-color: #ca8a04;
            color: #78350f;
        }

        @media (max-width: 768px) {
            .container {
                padding: 1rem;
                margin: 1rem auto;
            }

            .header {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }

            .detail-row {
                grid-template-columns: 1fr;
                gap: 1rem;
            }

            .detail-card {
                padding: 1rem;
            }
        }
    </style>
</head>
<body>
    @php
        $cartCount = auth()->check() ? \App\Models\CartItem::where('id_user', auth()->user()->id_user)->sum('quantity') : 0;
        $cartItems = auth()->check() ? \App\Models\CartItem::with('alat')->where('id_user', auth()->user()->id_user)->get() : collect();
    @endphp

    <header>
        <div class="header-content">
            <div class="nav-left">
                <a href="{{ route('dashboard') }}" class="logo">
                    <i class="fas fa-tools"></i> Peminjaman Alat
                </a>
                <nav class="nav-simple">
                    <a href="{{ route('alat.kategori') }}">Daftar Alat</a>
                </nav>
            </div>
            <div class="user-section">
                <div id="cart-wrapper" style="position:relative">
                    <button id="cart-button" class="cart-icon" type="button" aria-label="Keranjang">
                        <i class="fas fa-shopping-cart"></i>
                        <span class="cart-badge" id="cart-count">{{ $cartCount }}</span>
                    </button>

                    <div id="cart-dropdown" class="cart-dropdown">
                        <div class="cart-dropdown-header">Troli Peminjaman (<span id="cart-dropdown-count">{{ $cartCount }}</span>)</div>
                        <div class="cart-items" id="cart-items-list">
                            @forelse($cartItems as $ci)
                                <div class="cart-item">
                                    <div class="cart-item-name">{{ $ci->alat->nama_alat }}</div>
                                    <div class="cart-item-qty">{{ $ci->quantity ?? 1 }}</div>
                                </div>
                            @empty
                                <div class="cart-empty">Keranjang kosong.</div>
                            @endforelse
                        </div>
                        <div class="cart-actions">
                            <a href="{{ route('cart.index') }}" class="btn btn-outline">Lihat Keranjang</a>
                        </div>
                    </div>
                </div>
                <div class="user-card">
                    <div style="display:flex;align-items:center;gap:0.6rem">
                        @php
                            $__av_name = auth()->user()->name ?? 'U';
                            $__av_palette = ['#EF4444','#F97316','#F59E0B','#EAB308','#84CC16','#10B981','#06B6D4','#3B82F6','#6366F1','#8B5CF6','#EC4899','#F43F5E'];
                            $__av_idx = abs(crc32($__av_name)) % count($__av_palette);
                            $__av_color = $__av_palette[$__av_idx];
                        @endphp
                        <div class="user-avatar" style="background: {{ $__av_color }};">{{ strtoupper(substr($__av_name, 0, 1)) }}</div>
                        <div class="user-info-vert">
                            <div class="user-name">{{ auth()->user()->name ?? 'Pengguna' }}</div>
                            <div class="user-role">{{ optional(auth()->user())->role ?? '' }}</div>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('logout') }}" style="margin:0">
                        @csrf
                        <button type="submit" class="logout-red"><i class="fas fa-sign-out-alt"></i> Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </header>

    <div class="container">
        <div class="header">
            <h1>📋 Detail Peminjaman #{{ str_pad($peminjaman->id_peminjaman, 4, '0', STR_PAD_LEFT) }}</h1>
            <a href="{{ route('peminjaman.index') }}" class="breadcrumb-btn">← Kembali</a>
        </div>

        @if($peminjaman->status === 'pending')
            <div class="alert alert-warning">
                ⏳ Status permintaan Anda masih <strong>Menunggu Persetujuan</strong>. Petugas akan memproses dalam waktu singkat.
            </div>
        @elseif($peminjaman->status === 'ditolak')
            <div class="alert alert-warning">
                ❌ Permintaan peminjaman Anda telah <strong>Ditolak</strong>. Silakan hubungi petugas untuk informasi lebih lanjut.
            </div>
        @elseif($peminjaman->status === 'dipinjam')
            <div class="alert alert-info">
                ✅ Permintaan peminjaman Anda telah <strong>Disetujui</strong>. Kembalikan alat sebelum tanggal {{ $peminjaman->tgl_pengembalian }}.
            </div>
        @elseif($peminjaman->status === 'dikembalikan')
            <div class="alert alert-info">
                ✔️ Alat telah berhasil <strong>Dikembalikan</strong> dan diverifikasi oleh petugas.
            </div>
        @endif

        <div class="detail-card">
            <div class="section-title">ℹ️ Informasi Peminjaman</div>
            
            <div class="detail-row">
                <div class="detail-item">
                    <div class="detail-label">ID Peminjaman</div>
                    <div class="detail-value">#{{ str_pad($peminjaman->id_peminjaman, 4, '0', STR_PAD_LEFT) }}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Status</div>
                    <div class="detail-value">
                        <span class="status-badge status-{{ strtolower($peminjaman->status) }}">
                            @switch($peminjaman->status)
                                @case('pending')
                                    ⏳ Menunggu Persetujuan
                                    @break
                                @case('dipinjam')
                                    ✅ Disetujui & Dipinjam
                                    @break
                                @case('ditolak')
                                    ❌ Ditolak
                                    @break
                                @case('dikembalikan')
                                    ✔️ Dikembalikan
                                    @break
                                @default
                                    {{ ucfirst($peminjaman->status) }}
                            @endswitch
                        </span>
                    </div>
                </div>
            </div>

            <div class="detail-row">
                <div class="detail-item">
                    <div class="detail-label">Peminjam</div>
                    <div class="detail-value">{{ $peminjaman->user->name }}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Tanggal Permintaan</div>
                    <div class="detail-value">{{ $peminjaman->created_at ? $peminjaman->created_at->format('d/m/Y H:i') : '-' }}</div>
                </div>
            </div>

            <div class="detail-row">
                <div class="detail-item">
                    <div class="detail-label">Tanggal Disetujui</div>
                    <div class="detail-value">{{ $peminjaman->tgl_disetujui ? $peminjaman->tgl_disetujui : '-' }}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Tanggal Pengembalian</div>
                    <div class="detail-value">{{ $peminjaman->tgl_pengembalian ? $peminjaman->tgl_pengembalian : '-' }}</div>
                </div>
            </div>

            @if($peminjaman->id_petugas)
                <div class="detail-item">
                    <div class="detail-label">Petugas Penangani</div>
                    <div class="detail-value">{{ $peminjaman->petugas->name ?? '-' }}</div>
                </div>
            @endif
        </div>

        <div class="detail-card">
            <div class="section-title">📦 Alat Yang Dipinjam</div>
            
            @if($peminjaman->alat->isEmpty())
                <p style="color: #6b7280; text-align: center; padding: 2rem;">Tidak ada alat dalam peminjaman ini.</p>
            @else
                <table class="items-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Alat</th>
                            <th>Kategori</th>
                            <th>Jumlah</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($peminjaman->alat as $key => $detail)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td><strong>{{ $detail->alat->nama_alat }}</strong></td>
                                <td>{{ $detail->alat->kategori->nama_kategori ?? '-' }}</td>
                                <td>{{ $detail->qty }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>

        @if($peminjaman->status === 'dipinjam')
            <div class="detail-card">
                <div style="display: flex; gap: 1rem; justify-content: flex-end;">
                    <a href="{{ route('peminjaman.form-pengembalian', $peminjaman->id_peminjaman) }}" 
                       class="btn btn-primary" 
                       style="padding: 0.75rem 1.5rem; text-decoration: none; border-radius: 0.5rem; font-weight: 500;">
                        📦 Kembalikan Alat
                    </a>
                </div>
            </div>
        @endif
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var cartButton = document.getElementById('cart-button');
            var cartDropdown = document.getElementById('cart-dropdown');

            if (cartButton) {
                cartButton.addEventListener('click', function(e) {
                    e.stopPropagation();
                    cartDropdown.classList.toggle('show');
                });
            }

            document.addEventListener('click', function(e) {
                if (!e.target.closest('#cart-wrapper')) {
                    cartDropdown.classList.remove('show');
                }
            });
        });
    </script>
</body>
</html>
