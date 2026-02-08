<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Peminjam</title>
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
            min-height: 100vh;
            display: flex;
            flex-direction: column;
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
            max-width: 1100px;
            margin: 0 auto;
            padding: 2rem 1.5rem;
            flex: 1;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
            padding: 1.25rem 1.5rem;
            border-radius: 8px;
            margin-bottom: 2rem;
            border: 1px solid #bbf7d0;
            box-shadow: 0 2px 8px rgba(22, 163, 74, 0.1);
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-weight: 500;
        }

        .alert-success i {
            font-size: 1.3rem;
        }

        h1 {
            font-size: 2rem;
            margin-bottom: 0.5rem;
            color: #1f2937;
            font-weight: 700;
            letter-spacing: -0.5px;
        }

        h1 i {
            color: #667eea;
            margin-right: 0.5rem;
        }

        h2 {
            font-size: 1.5rem;
            margin: 2rem 0 1.5rem 0;
            color: #1f2937;
            border-bottom: none;
            padding-bottom: 0;
            font-weight: 700;
        }

        /* Empty State */
        .empty-state {
            background: white;
            padding: 4rem 2.5rem;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
            border: 1px solid #e5e7eb;
        }

        .empty-state i {
            font-size: 4rem;
            background: linear-gradient(135deg, #e9d5ff 0%, #f3e8ff 100%);
            color: #667eea;
            width: 100px;
            height: 100px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            border-radius: 50%;
        }

        .empty-state h3 {
            font-size: 1.4rem;
            margin-bottom: 0.75rem;
            color: #1f2937;
            font-weight: 600;
        }

        .empty-state p {
            color: #6b7280;
            margin-bottom: 2rem;
            font-size: 1rem;
        }

        /* Table */
        .table-wrapper {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            border: 1px solid #e5e7eb;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.95rem;
        }

        thead {
            background: linear-gradient(135deg, #3B82F6 0%, #1D4ED8 100%);
            border-bottom: 2px solid #1D4ED8;
        }

        th {
            padding: 1.25rem 1rem;
            text-align: left;
            font-weight: 600;
            color: white;
            font-size: 0.95rem;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        td {
            padding: 1.1rem 1rem;
            border-bottom: 1px solid #e5e7eb;
            color: #4b5563;
        }

        tbody tr {
            transition: all 0.2s ease;
        }

        tbody tr:hover {
            background: #f9fafb;
            box-shadow: inset 0 0 8px rgba(102, 126, 234, 0.05);
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        /* Badge */
        .badge {
            display: inline-block;
            padding: 0.5rem 0.9rem;
            border-radius: 6px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .badge-warning {
            background: #fef3c7;
            color: #92400e;
            border: 1px solid #fcd34d;
        }

        .badge-success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        /* Button */
        .btn {
            display: inline-block;
            padding: 0.7rem 1.4rem;
            border-radius: 8px;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background: linear-gradient(135deg, #10B981 0%, #059669 100%);
            color: white;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #059669 0%, #047857 100%);
            box-shadow: 0 6px 16px rgba(16, 185, 129, 0.4);
            transform: translateY(-2px);
        }

        .btn-sm {
            padding: 0.5rem 1rem;
            font-size: 0.85rem;
        }

        .action-link {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            transition: all 0.2s ease;
            display: inline-block;
        }

        .action-link:hover {
            background: rgba(102, 126, 234, 0.1);
            color: #764ba2;
        }

        /* Center button area */
        .action-center {
            text-align: center;
            margin: 3rem 0 2rem;
        }

        /* Responsive */
        @media (max-width: 768px) {
            header {
                padding: 1rem;
            }

            .header-content {
                paddingg: 0 1rem;
            }

            .nav-left {
                gap: 1rem;
            }

            .logo {
                font-size: 1.1rem;
            }

            .user-section {
                gap: 1rem;
            }

            table {
                font-size: 0.85rem;
            }

            th, td {
                padding: 0.8rem 0.5rem;
            }

            h1 {
                font-size: 1.5rem;
            }

            h2 {
                font-size: 1.2rem;
            }

            .empty-state {
                padding: 2.5rem 1.5rem;
            }

            .empty-state i {
                width: 80px;
                height: 80px;
                font-size: 3rem;
            }
        }
    </style>
</head>
<body>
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

    <main>

        @if($peminjaman->count() === 0)
            <div class="empty-state">
                <i class="fas fa-inbox"></i>
                <h3>Belum ada peminjaman</h3>
                <p>Anda belum meminjam alat apapun</p>
                <a href="{{ route('alat.kategori') }}" class="btn btn-primary">
                    Mulai Meminjam
                </a>
            </div>
        @else
            <h2>Peminjaman Aktif</h2>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>ID</th>
                            <th>Alat</th>
                            <th>Tanggal Permintaan</th>
                            <th>Status</th>
                            <th>Petugas</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($peminjaman as $key => $item)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>#{{ $item->id_peminjaman }}</td>
                                <td>
                                    @foreach($item->alat as $detail)
                                        <div>{{ $detail->alat->nama_alat }} ({{ $detail->qty }})</div>
                                    @endforeach
                                </td>
                                <td>{{ $item->created_at ? $item->created_at->format('d/m/Y H:i') : '-' }}</td>
                                <td>
                                    @if($item->status === 'pending')
                                        <span class="badge badge-warning">Menunggu</span>
                                    @elseif($item->status === 'dipinjam')
                                        <span class="badge badge-success">Dipinjam</span>
                                    @endif
                                </td>
                                <td>{{ $item->petugas ? $item->petugas->name : '-' }}</td>
                                <td>
                                    <a href="{{ route('peminjaman.detail', $item->id_peminjaman) }}" class="action-link">
                                        Lihat Detail
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="action-center">
                <a href="{{ route('alat.kategori') }}" class="btn btn-primary">
                    Meminjam Alat Lagi
                </a>
            </div>
        @endif
    </main>

    <script>
        const cartButton = document.getElementById('cart-button');
        const cartDropdown = document.getElementById('cart-dropdown');
        const cartItemsList = document.getElementById('cart-items-list');
        const cartCount = document.getElementById('cart-count');
        const cartDropdownCount = document.getElementById('cart-dropdown-count');
        let prevCount = {{ $cartCount }};

        // Animate cart icon and badge
        function animateCart() {
            cartButton.classList.add('bounce');
            cartCount.classList.add('pulse');
            
            setTimeout(() => {
                cartButton.classList.remove('bounce');
                cartCount.classList.remove('pulse');
            }, 600);
        }

        // Fetch cart items
        function updateCart() {
            fetch('{{ route("cart.count") }}')
                .then(response => response.json())
                .then(data => {
                    const currentCount = data.count;
                    
                    // Animate if count changed
                    if (currentCount !== prevCount) {
                        animateCart();
                        prevCount = currentCount;
                    }
                    
                    cartCount.textContent = data.count;
                    cartDropdownCount.textContent = data.count;
                    
                    if (data.items && data.items.length > 0) {
                        cartItemsList.innerHTML = data.items.map(item => `
                            <div class="cart-item">
                                <div class="cart-item-name">${item.nama_alat}</div>
                                <div class="cart-item-qty">1</div>
                            </div>
                        `).join('');
                    } else {
                        cartItemsList.innerHTML = '<div class="cart-empty">Keranjang kosong.</div>';
                    }
                })
                .catch(error => console.error('Error:', error));
        }

        // Toggle cart dropdown
        cartButton.addEventListener('click', function(e) {
            e.stopPropagation();
            cartDropdown.classList.toggle('show');
            if(cartDropdown.classList.contains('show')) updateCart();
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', function(e) {
            if (!cartButton.contains(e.target) && !cartDropdown.contains(e.target)) {
                cartDropdown.classList.remove('show');
            }
        });
    </script>
</body>
</html>
