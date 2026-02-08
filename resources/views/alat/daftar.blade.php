<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Alat - {{ $kategori->nama_kategori }}</title>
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



        /* Main */
        main {
            max-width: 100%;
            margin: 0;
            padding: 30px;
            margin-top: 0;
            background: #f8fafc;
        }

        .container {
            max-width: 100%;
            margin: 0;
            padding: 0;
        }

        h1 {
            font-size: 2rem;
            margin-bottom: 24px;
            color: #1f2937;
            font-weight: 700;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #e5e7eb;
        }

        .page-header-title {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .page-header-title h2 {
            font-size: 1.75rem;
            color: #1f2937;
            margin: 0;
            font-weight: 700;
        }

        .page-header-title p {
            color: #6b7280;
            font-size: 0.9rem;
            margin: 0;
        }

        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 24px;
            font-size: 0.9rem;
        }

        .breadcrumb a {
            color: #3b82f6;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .breadcrumb a:hover {
            color: #2563eb;
            text-decoration: underline;
        }

        .breadcrumb-sep {
            color: #d1d5db;
            margin: 0 4px;
        }

        .user-info-section {
            display: none;
        }

        .user-detail {
            display: none;
        }

        .table-container {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background: #f3f4f6;
            border-bottom: 2px solid #e5e7eb;
        }

        th {
            color: #374151;
            padding: 16px;
            text-align: center;
            font-weight: 600;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        td {
            padding: 14px 16px;
            border-bottom: 1px solid #e5e7eb;
            text-align: center;
            font-size: 0.95rem;
        }

        tbody tr:hover {
            background-color: #f9fafb;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        .badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .badge-tersedia {
            background-color: #dcfce7;
            color: #166534;
        }

        .badge-dipinjam {
            background-color: #fee2e2;
            color: #991b1b;
        }

        .count-badge {
            background: #dbeafe;
            color: #0c2340;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .stok-count {
            font-weight: 600;
            font-size: 1rem;
        }

        .stok-available {
            color: #28a745;
        }

        .stok-empty {
            color: #dc3545;
            font-weight: 700;
        }

        .empty-state {
            background: white;
            border-radius: 12px;
            padding: 60px 30px;
            text-align: center;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
        }

        .empty-state-icon {
            font-size: 3rem;
            margin-bottom: 16px;
            color: #d1d5db;
        }

        .empty-state-title {
            font-size: 1.1rem;
            color: #6b7280;
            margin: 0;
        }

        /* Buttons */
        .btn{
            display:inline-block;
            padding:0.6rem 1.2rem;
            border-radius:6px;
            border:none;
            cursor:pointer;
            font-weight:600;
            transition:all 0.3s ease;
            font-size:0.95rem;
        }
        .btn-success{
            background:#059669;
            color:#fff;
            box-shadow:0 2px 6px rgba(5, 150, 105, 0.3);
        }
        .btn-success:hover{
            background:#047857;
            box-shadow:0 4px 12px rgba(5, 150, 105, 0.4);
            transform:translateY(-2px);
        }
        .btn-info{
            background:#06b6d4;
            color:#fff;
            box-shadow:0 2px 6px rgba(6, 182, 212, 0.3);
        }
        .btn-info:hover{
            background:#0891b2;
            box-shadow:0 4px 12px rgba(6, 182, 212, 0.4);
            transform:translateY(-2px);
        }
        .btn-outline{
            background:#fff;
            border:1px solid #e5e7eb;
            color:#374151;
            padding:0.45rem 0.8rem;
            border-radius:6px;
            text-decoration:none;
            display:inline-block;
        }

        /* Cart icon & dropdown */
        .cart-icon{
            background:transparent;
            border:none;
            position:relative;
            cursor:pointer;
            padding:6px;
            border-radius:6px;
            transition:all 0.3s ease;
            display:flex;
            align-items:center;
            justify-content:center;
        }
        .cart-icon:hover{
            background:#f0f9ff;
            transform:scale(1.1);
        }

        .cart-icon.bounce {
            animation: cartBounce 0.6s ease-out;
        }

        .cart-badge.pulse {
            animation: badgePulse 0.6s ease-out;
        }

        .cart-badge{
            position:absolute;
            top:-8px;
            right:-8px;
            background:linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            color:#fff;
            font-size:0.75rem;
            padding:3px 7px;
            border-radius:999px;
            font-weight:700;
            box-shadow:0 2px 8px rgba(239, 68, 68, 0.4);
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

        @media (max-width: 768px) {
            main {
                padding: 20px;
            }

            .breadcrumb {
                flex-wrap: wrap;
                font-size: 0.85rem;
            }

            .page-header {
                flex-direction: column;
                gap: 1rem;
            }

            .page-header-title h2 {
                font-size: 1.4rem;
            }

            table {
                font-size: 0.85rem;
            }

            th, td {
                padding: 10px 8px;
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
        <div class="breadcrumb">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <span class="breadcrumb-sep">›</span>
            <a href="{{ route('alat.kategori') }}">Daftar Kategori</a>
            <span class="breadcrumb-sep">›</span>
            <span>{{ $kategori->nama_kategori }}</span>
        </div>

        <div class="page-header">
            <div class="page-header-title">
                <h2>{{ $kategori->nama_kategori }}</h2>
                <p>Total alat tersedia: <strong>{{ $alat->count() }} item</strong></p>
            </div>
        </div>

        <div class="container">

        @if($alat->count() > 0)
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            @if($userRole === 'admin')
                                <th>ID Alat</th>
                                <th>ID Kategori</th>
                            @endif
                            <th>Nama Alat</th>
                            <th>Jumlah Stok</th>
                            <th>Status</th>
                            @if($userRole === 'peminjam')
                                <th>Aksi</th>
                            @endif
                            @if($userRole === 'admin')
                                <th>Dibuat</th>
                                <th>Diperbarui</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($alat as $item)
                            <tr>
                                @if($userRole === 'admin')
                                    <td><strong>#{{ $item->id_alat }}</strong></td>
                                    <td>{{ $item->id_kategori }}</td>
                                @endif
                                <td><strong>{{ $item->nama_alat }}</strong></td>
                                <td>
                                    <span class="stok-count @if($item->jumlah_stok > 0) stok-available @else stok-empty @endif">
                                        {{ $item->jumlah_stok }}
                                    </span>
                                </td>
                                {{-- aksi buttons previously rendered here; moved below to follow Status column --}}
                                <td>
                                    @if($item->jumlah_stok == 0)
                                        <span class="badge badge-dipinjam">Habis Dipinjam</span>
                                    @else
                                        <span class="badge badge-tersedia">Tersedia</span>
                                    @endif
                                </td>

                                @if($userRole === 'peminjam')
                                    <td>
                                        @if($item->jumlah_stok > 0)
                                            <div style="display:flex;gap:0.75rem;justify-content:center;align-items:center;flex-wrap:wrap">
                                                <form method="GET" action="{{ route('checkout.now', ['id' => $item->id_alat]) }}" style="margin:0">
                                                    <button type="submit" class="btn btn-success" style="padding: 10px 24px; font-size: 0.85rem; white-space: nowrap; width: fit-content;">Pinjam</button>
                                                </form>
                                                <button type="button" class="btn btn-info btn-add-cart" style="padding: 10px 24px; font-size: 0.85rem; white-space: nowrap; width: fit-content;" data-id="{{ $item->id_alat }}" data-csrf="{{ csrf_token() }}" title="Tambah ke Keranjang">+ Keranjang</button>
                                            </div>
                                        @endif
                                    </td>
                                @endif
                                @if($userRole === 'admin')
                                    <td>{{ $item->created_at ? $item->created_at->format('d/m/Y H:i') : '-' }}</td>
                                    <td>{{ $item->updated_at ? $item->updated_at->format('d/m/Y H:i') : '-' }}</td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty-state">
                <div class="empty-state-icon">📦</div>
                <p class="empty-state-title">Tidak ada alat dalam kategori ini.</p>
            </div>
        @endif
        </div>
    </main>

    <script>
        const cartButton = document.getElementById('cart-button');
        const cartDropdown = document.getElementById('cart-dropdown');
        const cartItemsList = document.getElementById('cart-items-list');
        const cartCount = document.getElementById('cart-count');
        const cartDropdownCount = document.getElementById('cart-dropdown-count');

        // Fetch cart items
        function updateCart() {
            fetch('{{ route("cart.count") }}')
                .then(response => response.json())
                .then(data => {
                    cartCount.textContent = data.count;
                    cartDropdownCount.textContent = data.count;
                    
                    if (data.items && data.items.length > 0) {
                        cartItemsList.innerHTML = data.items.map(item => `
                            <div class="cart-item">
                                <div class="cart-item-name">${item.nama_alat}</div>
                                <div class="cart-item-qty">${item.quantity}</div>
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

        // AJAX Add to Cart Handler
        document.querySelectorAll('.btn-add-cart').forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const alatId = this.dataset.id;
                const csrfToken = this.dataset.csrf;
                const originalText = this.textContent;
                
                // Disable button during request
                this.disabled = true;
                this.textContent = 'Menambahkan...';

                fetch(`/cart/add/${alatId}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({}),
                })
                .then(response => response.json())
                .then(data => {
                    this.disabled = false;
                    this.textContent = originalText;

                    if (data.success) {
                        // Update cart badge immediately with response data
                        cartCount.textContent = data.totalQuantity;
                        cartDropdownCount.textContent = data.totalQuantity;
                        
                        // Show success message
                        const msgElement = document.createElement('div');
                        msgElement.className = 'alert-success';
                        msgElement.style.cssText = 'position:fixed;top:80px;right:20px;background:#10b981;color:white;padding:16px;border-radius:8px;z-index:1000;max-width:300px;box-shadow:0 4px 12px rgba(0,0,0,0.15);';
                        msgElement.textContent = data.message;
                        document.body.appendChild(msgElement);
                        
                        setTimeout(() => msgElement.remove(), 3000);

                        // Update cart items list if dropdown is open
                        if(cartDropdown.classList.contains('show')) {
                            updateCart();
                        }
                    } else {
                        // Show error message
                        const msgElement = document.createElement('div');
                        msgElement.className = 'alert-error';
                        msgElement.style.cssText = 'position:fixed;top:80px;right:20px;background:#ef4444;color:white;padding:16px;border-radius:8px;z-index:1000;max-width:300px;box-shadow:0 4px 12px rgba(0,0,0,0.15);';
                        msgElement.textContent = data.message;
                        document.body.appendChild(msgElement);
                        
                        setTimeout(() => msgElement.remove(), 4000);
                    }
                })
                .catch(error => {
                    this.disabled = false;
                    this.textContent = originalText;
                    console.error('Error:', error);
                    
                    const msgElement = document.createElement('div');
                    msgElement.style.cssText = 'position:fixed;top:80px;right:20px;background:#ef4444;color:white;padding:16px;border-radius:8px;z-index:1000;max-width:300px;box-shadow:0 4px 12px rgba(0,0,0,0.15);';
                    msgElement.textContent = 'Terjadi kesalahan saat menambahkan ke keranjang.';
                    document.body.appendChild(msgElement);
                    
                    setTimeout(() => msgElement.remove(), 4000);
                });
            });
        });
    </script>
</body>
</html>
