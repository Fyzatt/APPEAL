<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Keranjang Peminjaman</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
            color: #1f2937;
            padding-top: 80px;
        }

        /* Header */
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
            width: 100%;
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

        /* Admin-like right navbar */
        .user-card{display:flex;align-items:center;gap:12px;background:transparent;border-radius:8px}
        .user-info-vert{display:flex;flex-direction:column;line-height:1.2}
        .user-role{font-size:12px;color:#6b7280;font-weight:500}
        .logout-red{background:#ef4444;color:#fff;border:none;padding:8px 16px;border-radius:6px;font-weight:600;cursor:pointer;display:flex;align-items:center;gap:8px;font-size:13px;transition:all 0.3s ease}
        .logout-red:hover{background:#dc2626;transform:translateY(-2px);box-shadow:0 4px 12px rgba(239,68,68,0.3)}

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

        .cart-dropdown.open {
            display: flex;
        }

        .cart-icon.bounce {
            animation: cartBounce 0.6s ease-out;
        }

        .cart-badge.pulse {
            animation: badgePulse 0.6s ease-out;
        }

        @keyframes cartBounce {
            0% { transform: scale(1); }
            25% { transform: scale(1.2) rotateZ(-5deg); }
            50% { transform: scale(1); }
            75% { transform: scale(1.15) rotateZ(5deg); }
            100% { transform: scale(1); }
        }

        @keyframes badgePulse {
            0% { transform: scale(0.8); opacity: 0.5; }
            50% { transform: scale(1.3); }
            100% { transform: scale(1); opacity: 1; }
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

        .cart-icon:hover {
            background: #f0f9ff;
            transform: scale(1.1);
            transition: all 0.3s ease;
        }

        .cart-icon.bounce {
            animation: cartBounce 0.6s ease-out;
        }

        .cart-badge.pulse {
            animation: badgePulse 0.6s ease-out;
        }

        @keyframes cartBounce {
            0% {
                transform: scale(1);
            }
            25% {
                transform: scale(1.2) rotateZ(-5deg);
            }
            50% {
                transform: scale(1);
            }
            75% {
                transform: scale(1.15) rotateZ(5deg);
            }
            100% {
                transform: scale(1);
            }
        }

        @keyframes badgePulse {
            0% {
                transform: scale(0.8);
                opacity: 0.5;
            }
            50% {
                transform: scale(1.3);
            }
            100% {
                transform: scale(1);
                opacity: 1;
            }
        }

        /* Main */
        main {
            max-width: 100%;
            margin: 0;
            padding: 2rem 1.5rem;
            margin-top: 80px;
            min-height: 100vh;
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .header h1 {
            font-size: 2rem;
            color: #333;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .breadcrumb-btn {
            padding: 0.6rem 1.2rem;
            background: white;
            color: #007bff;
            text-decoration: none;
            border-radius: 6px;
            border: 1px solid #007bff;
            transition: all 0.3s ease;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
        }

        .breadcrumb-btn:hover {
            background: #007bff;
            color: white;
            transform: translateY(-2px);
        }

        .cart-wrapper {
            display: grid;
            grid-template-columns: 1fr 320px;
            gap: 2rem;
        }

        .cart-items-section {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .cart-items-header {
            background: #f8f9fa;
            color: #333;
            padding: 1.5rem;
            font-weight: 600;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #dee2e6;
        }

        .items-count {
            background: #e7f3ff;
            color: #007bff;
            padding: 0.25rem 0.75rem;
            border-radius: 4px;
            font-size: 0.85rem;
            font-weight: 700;
        }

        .items-list {
            max-height: 500px;
            overflow-y: auto;
        }

        .items-list::-webkit-scrollbar {
            width: 8px;
        }

        .items-list::-webkit-scrollbar-track {
            background: #f3f4f6;
        }

        .items-list::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }

        .items-list::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        .item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1.5rem;
            border-bottom: 1px solid #e5e7eb;
            transition: all 0.3s ease;
        }

        .item:last-child {
            border-bottom: none;
        }

        .item:hover {
            background: #f8fafc;
            padding-left: 2rem;
        }

        .item-info {
            flex: 1;
        }

        .item-name {
            font-weight: 700;
            color: #1f2937;
            font-size: 1rem;
            margin-bottom: 0.4rem;
        }

        .item-category {
            color: #6b7280;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 0.3rem;
        }

        .item-actions {
            display: flex;
            gap: 0.75rem;
            align-items: center;
        }

        .qty-badge {
            background: #e0e7ff;
            color: #4f46e5;
            padding: 0.4rem 0.8rem;
            border-radius: 6px;
            font-weight: 700;
            font-size: 0.9rem;
        }

        .btn-remove {
            background: #fee2e2;
            color: #dc2626;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
            font-size: 0.85rem;
        }

        .btn-remove:hover {
            background: #dc2626;
            color: white;
            transform: scale(1.05);
        }

        .empty-state {
            padding: 3rem;
            text-align: center;
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .empty-state-icon {
            font-size: 4rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }

        .empty-state p {
            color: #6b7280;
            font-size: 1.1rem;
            margin-bottom: 1.5rem;
        }

        .empty-state-btn {
            padding: 0.8rem 1.6rem;
            background: #10b981;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .empty-state-btn:hover {
            background: #059669;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
        }

        .sidebar {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .summary-box {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 90px;
        }

        .summary-title {
            font-weight: 700;
            color: #1f2937;
            font-size: 1.1rem;
            margin-bottom: 1rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid #e5e7eb;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.75rem;
            color: #6b7280;
            font-size: 0.95rem;
        }

        .summary-row.total {
            font-weight: 700;
            font-size: 1.2rem;
            color: #1f2937;
            border-top: 2px solid #e5e7eb;
            padding-top: 1rem;
            margin-top: 1rem;
        }

        .btn-checkout {
            width: 100%;
            padding: 1rem;
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 700;
            font-size: 1rem;
            transition: all 0.3s ease;
            margin-top: 1.5rem;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
        }

        .btn-checkout:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(16, 185, 129, 0.4);
        }

        .btn-checkout:active {
            transform: translateY(0);
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            border-left: 4px solid #dc2626;
            animation: slideDown 0.3s ease-out;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 768px) {
            .container {
                margin: 1rem;
                padding: 1rem;
            }

            .header {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }

            .cart-wrapper {
                grid-template-columns: 1fr;
            }

            .summary-box {
                position: static;
            }

            .item {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }

            .item-actions {
                width: 100%;
                justify-content: space-between;
            }
        }
    </style>
</head>
<body>
    @php
        $cartCount = auth()->check() ? \App\Models\CartItem::where('id_user', auth()->user()->id_user)->count() : 0;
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
                {{-- cart icon removed on cart page to avoid redundant control --}}
                <div class="user-card">
                    <div style="display:flex;align-items:center;gap:0.6rem">
                        @php
                            $__av_name = auth()->user()->name ?? 'U';
                            $__av_palette = ['#EF4444','#F97316','#F59E0B','#EAB308','#84CC16','#10B981','#06B6D4','#3B82F6','#6366F1','#8B5CF6','#EC4899','#F43F5E'];
                            $__av_idx = abs(crc32($__av_name)) % count($__av_palette);
                            $__av_color = $__av_palette[$__av_idx];
                        @endphp
                        <div class="user-avatar" style="background: {{ $__av_color }};">{{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}</div>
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

    <main>
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-shopping-cart"></i> Troli Peminjaman</h1>
                <a href="{{ route('alat.kategori') }}" class="breadcrumb-btn">← Kembali</a>
            </div>

            @if(session('error'))
                <div class="alert-error">{{ session('error') }}</div>
            @endif

            @if($items->isEmpty())
                <div class="empty-state">
                    <div class="empty-state-icon">📦</div>
                    <p>Keranjang Anda kosong</p>
                    <a href="{{ route('alat.kategori') }}" class="empty-state-btn">Mulai Meminjam Alat</a>
                </div>
            @else
                <div class="cart-wrapper">
                    <div class="cart-items-section">
                        <div class="cart-items-header">
                            <span>Daftar Alat</span>
                        <span class="items-count">{{ $items->count() }} item</span>
                    </div>
                    <div class="items-list">
                        @foreach($items as $it)
                            <div class="item">
                                <div class="item-info">
                                    <div class="item-name">{{ $it->alat->nama_alat ?? ($it->nama_alat ?? '') }}</div>
                                    <div class="item-category">
                                        <span>📂</span>
                                        <span>{{ $it->alat->kategori->nama_kategori ?? '-' }}</span>
                                    </div>
                                </div>
                                <div class="item-actions">
                                    <span class="qty-badge">Qty: {{ $it->quantity ?? 1 }}</span>
                                    <form method="POST" action="{{ route('cart.remove', ['id' => $it->alat->id_alat ?? $it->id_alat]) }}" style="margin: 0;">
                                        @csrf
                                        <button type="submit" class="btn-remove">Hapus</button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="sidebar">
                    <div class="summary-box">
                        <div class="summary-title">Ringkasan Peminjaman</div>
                        <div class="summary-row">
                            <span>Total Alat:</span>
                            <span><strong>{{ $items->sum('quantity') ?? 0 }} item</strong></span>
                        </div>
                        <div class="summary-row">
                            <span>Status:</span>
                            <span style="color: #059669; font-weight: 600;">Siap Pinjam</span>
                        </div>
                        
                        <form method="GET" action="{{ route('checkout.show') }}" style="margin: 0;">
                            <button type="submit" class="btn-checkout">Lanjut ke Peminjaman</button>
                        </form>
                    </div>

                </div>
            </div>
        @endif
        </div>
    </main>

    {{-- cart script removed on cart page (dropdown not needed here) --}}
</body>
</html>
