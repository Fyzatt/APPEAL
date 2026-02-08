<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Kategori Alat</title>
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

        .user-name {
            font-weight: 600;
            font-size: 14px;
            color: #1f2937;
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

        .cart-dropdown.open {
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

        /* Main Content */
        main {
            max-width: 100%;
            margin: 0;
            padding: 30px;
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

        .page-header-actions {
            display: flex;
            gap: 12px;
        }

        /* Buttons */
        .btn-primary {
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-weight: 500;
            transition: all 0.3s ease;
            font-size: 13px;
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
        }

        .btn-secondary {
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-weight: 500;
            transition: all 0.3s ease;
            font-size: 13px;
            background: #6b7280;
            color: white;
        }

        .btn-secondary:hover {
            background: #4b5563;
        }

        .btn-view {
            background: #3b82f6;
            color: white;
            padding: 8px 12px;
            font-size: 12px;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
        }

        .btn-view:hover {
            background: #2563eb;
        }

        /* Cards Grid */
        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(430px, 1fr));
            gap: 24px;
            margin-bottom: 30px;
        }

        .category-card {
            background: white;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            color: inherit;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            gap: 0;
            border: 2px solid transparent;
            min-height: 300px;
        }

        .category-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.12);
            border-color: #3b82f6;
        }

        .card-header {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 12px;
            text-align: center;
        }

        .card-icon {
            width: 48px;
            height: 48px;
            border-radius: 8px;
            background: linear-gradient(135deg, #FCD34D 0%, #F59E0B 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 24px;
        }

        .card-title {
            font-size: 16px;
            font-weight: 700;
            color: #1f2937;
            flex: 1;
        }

        .card-body {
            display: none;
        }

        .card-count {
            display: none;
        }

        .card-action {
            display: none;
        }

        /* Tables - Hidden */
        .table-responsive {
            display: none;
        }

        table {
            display: none;
        }

        .action-buttons {
            display: flex;
            gap: 8px;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: 12px;
        }

        .empty-state-icon {
            font-size: 48px;
            color: #d1d5db;
            margin-bottom: 20px;
        }

        .empty-state-title {
            font-size: 18px;
            font-weight: 600;
            color: #374151;
            margin-bottom: 10px;
        }

        .empty-state-text {
            color: #6b7280;
            margin-bottom: 20px;
        }

        /* Count Badge */
        .count-badge {
            display: inline-block;
            background: #dbeafe;
            color: #0c2340;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .cards-grid {
                grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
                gap: 20px;
            }
        }

        @media (max-width: 768px) {
            main {
                padding: 20px;
            }

            .page-header {
                margin-bottom: 24px;
                padding-bottom: 16px;
            }

            .page-header h2 {
                font-size: 24px;
            }

            .cards-grid {
                grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
                gap: 16px;
            }

            .category-card {
                padding: 20px;
                gap: 12px;
            }

            .card-header {
                gap: 10px;
            }

            .card-icon {
                width: 40px;
                height: 40px;
                font-size: 20px;
            }

            .card-title {
                font-size: 14px;
            }

            .card-count-value {
                font-size: 20px;
            }

            .card-action {
                font-size: 11px;
                padding: 6px 12px;
            }
        }

        @media (max-width: 480px) {
            main {
                padding: 16px;
            }

            .page-header h2 {
                font-size: 20px;
            }

            .cards-grid {
                grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
                gap: 14px;
            }

            .category-card {
                min-height: 160px;
                padding: 16px;
            }

            .card-header {
                gap: 8px;
            }

            .card-icon {
                width: 40px;
                height: 40px;
                font-size: 20px;
            }

            .card-title {
                font-size: 13px;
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
        <!-- Breadcrumb -->
        <div class="breadcrumb">
            <a href="{{ route('dashboard') }}"><i class="fas fa-home"></i> Dashboard</a>
            <i class="fas fa-chevron-right"></i>
            <span>Daftar Kategori</span>
        </div>

        <!-- Page Header -->
        <div class="page-header">
            <h2>Daftar Kategori Alat</h2>
        </div>

        <!-- Categories Grid -->
        @if($kategoris->count() > 0)
            <div class="cards-grid">
                @foreach($kategoris as $kategori)
                    <a href="{{ route('alat.daftar', $kategori->id_kategori) }}" class="category-card">
                        <div class="card-header">
                            <div class="card-icon">
                                <i class="fas fa-box"></i>
                            </div>
                            <h3 class="card-title">{{ $kategori->nama_kategori }}</h3>
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <div class="empty-state">
                <div class="empty-state-icon"><i class="fas fa-folder-open"></i></div>
                <div class="empty-state-title">Belum ada kategori</div>
                <div class="empty-state-text">Hubungi administrator untuk menambahkan kategori alat</div>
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
            cartDropdown.classList.toggle('open');
            if(cartDropdown.classList.contains('open')) updateCart();
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', function(e) {
            if (!cartButton.contains(e.target) && !cartDropdown.contains(e.target)) {
                cartDropdown.classList.remove('open');
            }
        });
    </script>
</body>
</html>
