<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Checkout Peminjaman</title>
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
            font-size: 1.2rem;
            font-weight: bold;
            color: #333;
            text-decoration: none;
        }

        .nav-simple {
            display: flex;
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
            gap: 1rem;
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
            flex-shrink: 0;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .user-name {
            font-weight: 600;
            color: #1f2937;
            font-size: 14px;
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

        .checkout-wrapper {
            display: grid;
            grid-template-columns: 1fr 320px;
            gap: 2rem;
        }

        .checkout-content {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .section-header {
            background: #f8f9fa;
            color: #333;
            padding: 1.5rem;
            font-weight: 600;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            border-bottom: 2px solid #dee2e6;
        }

        .section {
            padding: 2rem;
            border-bottom: 1px solid #e5e7eb;
        }

        .section:last-child {
            border-bottom: none;
        }

        .items-list {
            max-height: 400px;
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
            padding: 1.2rem;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            margin-bottom: 1rem;
            transition: all 0.3s ease;
            animation: slideIn 0.3s ease-out;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .item:last-child {
            margin-bottom: 0;
        }

        .item:hover {
            border-color: #10b981;
            background: #f8fafc;
            box-shadow: 0 2px 8px rgba(16, 185, 129, 0.1);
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

        .item-qty {
            background: #e0e7ff;
            color: #4f46e5;
            padding: 0.4rem 0.8rem;
            border-radius: 6px;
            font-weight: 700;
            font-size: 0.9rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group:last-child {
            margin-bottom: 0;
        }

        label {
            display: block;
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 0.5rem;
            font-size: 0.95rem;
        }

        input[type="email"],
        input[type="text"],
        input[type="tel"],
        input[type="date"] {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            font-family: inherit;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: white;
        }

        input[type="email"]:focus,
        input[type="text"]:focus,
        input[type="tel"]:focus,
        input[type="date"]:focus {
            outline: none;
            border-color: #10b981;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
            background: #fafbfc;
        }

        input[type="email"]::placeholder,
        input[type="text"]::placeholder,
        input[type="tel"]::placeholder {
            color: #9ca3af;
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

        .summary-row.highlight {
            font-weight: 700;
            font-size: 1rem;
            color: #10b981;
            border-top: 1px solid #e5e7eb;
            padding-top: 0.75rem;
            margin-top: 0.75rem;
        }

        .btn-submit {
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

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(16, 185, 129, 0.4);
        }

        .btn-submit:active {
            transform: translateY(0);
        }

        .info-box {
            background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
            border: 2px solid #93c5fd;
            border-radius: 8px;
            padding: 1.5rem;
            width: 380px;
            max-width: 108%;
            color: #1e40af;
        }

        .info-box strong {
            display: block;
            margin-bottom: 0.5rem;
            color: #1e3a8a;
        }

        .info-list {
            list-style: none;
            font-size: 0.9rem;
            line-height: 1.8;
        }

        .info-list li {
            margin-bottom: 0.5rem;
        }

        .info-list li:before {
            content: "✓ ";
            color: #0284c7;
            font-weight: 700;
            margin-right: 0.5rem;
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

            .checkout-wrapper {
                grid-template-columns: 1fr;
            }

            .summary-box {
                position: static;
            }

            .section {
                padding: 1.5rem;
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
            </div>
            <div class="user-section">
                {{-- cart icon removed on checkout page to avoid redundant control --}}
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
                <h1><i class="fas fa-clipboard-check"></i> Checkout Peminjaman</h1>
                <a href="{{ route('cart.index') }}" class="breadcrumb-btn">← Kembali ke Keranjang</a>
            </div>

            @if($errors->any())
                <div class="alert-error">
                <strong>⚠️ Error:</strong> {{ $errors->first() }}
            </div>
        @endif

        <div class="checkout-wrapper">
            <div class="checkout-content">
                <!-- Detail Alat Section -->
                <div style="border-bottom: 1px solid #e5e7eb;">
                    <div class="section-header">
                        📦 Daftar Alat yang Dipinjam
                    </div>
                    <div class="section">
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
                                    <span class="item-qty">{{ $it->quantity ?? 1 }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Form Section -->
                <div>
                    <div class="section-header">
                        👤 Informasi Kontak
                    </div>
                    <div class="section">
                        <form method="POST" action="{{ route('checkout.store') }}">
                            @csrf
                            @foreach($items as $it)
                                <!-- Support both CartItem and direct checkout -->
                                <input type="hidden" name="item_ids[]" value="{{ $it->alat->id_alat ?? $it->id_alat ?? '' }}">
                                <input type="hidden" name="quantities[]" value="{{ $it->quantity ?? 1 }}">
                            @endforeach

                            <div class="form-group">
                                <label for="email">📧 Email</label>
                                <input 
                                    type="email" 
                                    id="email"
                                    name="email" 
                                    value="{{ old('email', auth()->user()->email) }}" 
                                    required
                                    placeholder="contoh@email.com"
                                    autocomplete="email"
                                >
                                <div class="invalid-feedback" id="emailError" style="color:#b91c1c;margin-top:0.5rem;font-size:0.95rem"></div>
                            </div>

                            <div class="form-group">
                                <label for="phone">📱 No HP</label>
                                <input 
                                    type="tel" 
                                    id="phone"
                                    name="phone" 
                                    value="{{ old('phone') }}" 
                                    placeholder="08123456789"
                                    required
                                    pattern="[0-9+\-\s]{6,20}"
                                    title="Hanya angka, spasi, + atau - (6-20 karakter)"
                                    inputmode="tel"
                                >
                                <div class="invalid-feedback" id="phoneError" style="color:#b91c1c;margin-top:0.5rem;font-size:0.95rem"></div>
                            </div>

                            <button type="submit" class="btn-submit">Konfirmasi Peminjaman</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Sidebar Summary -->
            <div class="sidebar">
                <div class="summary-box">
                    <div class="summary-title">📋 Ringkasan</div>
                    <div class="summary-row">
                        <span>Total Alat:</span>
                        <span><strong>{{ $items->count() }} item</strong></span>
                    </div>
                    <div class="summary-row highlight">
                        <span>Status:</span>
                        <span>Siap Dikonfirmasi</span>
                    </div>
                </div>

                <div class="summary-box info-box">
                    <strong>ℹ️ Syarat & Ketentuan</strong>
                    <ul class="info-list">
                        <li>Jaga alat dengan baik selama peminjaman</li>
                        <li>Kembalikan tepat waktu sesuai jadwal</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Checkout form validation
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.querySelector('form[action="{{ route('checkout.store') }}"]');
            if (!form) return;
            const email = document.getElementById('email');
            const phone = document.getElementById('phone');
            
            const emailError = document.getElementById('emailError');
            const phoneError = document.getElementById('phoneError');

            function validateEmail() {
                if (!email.checkValidity()) {
                    if (email.validity.valueMissing) emailError.textContent = 'Email wajib diisi.';
                    else emailError.textContent = 'Format email tidak valid.';
                    return false;
                }
                emailError.textContent = '';
                return true;
            }

            function validatePhone() {
                if (!phone.checkValidity()) {
                    if (phone.validity.valueMissing) phoneError.textContent = 'Nomor HP wajib diisi.';
                    else phoneError.textContent = 'Format nomor HP tidak valid.';
                    return false;
                }
                phoneError.textContent = '';
                return true;
            }

            email.addEventListener('input', validateEmail);
            phone.addEventListener('input', validatePhone);

            form.addEventListener('submit', function (e) {
                const vEmail = validateEmail();
                const vPhone = validatePhone();
                
                if (!vEmail || !vPhone) {
                    e.preventDefault();
                    const firstInvalid = [email, phone].find(el => !el.checkValidity());
                    if (firstInvalid) firstInvalid.focus();
                }
            });
        });
    </script>
        </div>
    </main>

</body>
</html>
