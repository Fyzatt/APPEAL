<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Persetujuan Peminjaman - Petugas</title>
    <link rel="stylesheet" href="{{ asset('dashboard.css') }}">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #1f2937;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Header (consistent with petugas dashboard) */
        .header {
            background: white;
            padding: 1.25rem 1.5rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 999;
        }

        .header .navbar-brand h1 {
            margin: 0;
            color: #667eea;
            font-size: 1.25rem;
            font-weight: 700;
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
        }

        .logout-button {
            background: #ef4444;
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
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

        .btn-back {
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

        .btn-back:hover {
            background: #10b981;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
        }

        .card {
            background: white;
            border-radius: 12px;
            padding: 2rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
        }

        .card-title {
            font-size: 1.3rem;
            color: #10b981;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .info-item {
            padding: 1rem;
            background: #f9fafb;
            border-radius: 8px;
            border-left: 4px solid #10b981;
        }

        .info-label {
            font-size: 0.9rem;
            color: #6b7280;
            margin-bottom: 0.3rem;
            font-weight: 600;
        }

        .info-value {
            font-size: 1rem;
            color: #1f2937;
            font-weight: 600;
        }

        .items-list {
            margin: 1.5rem 0;
        }

        .items-list h3 {
            color: #374151;
            margin-bottom: 1rem;
            font-size: 1.1rem;
        }

        .item-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.75rem 1rem;
            background: #f9fafb;
            border-radius: 6px;
            margin-bottom: 0.75rem;
            border-left: 3px solid #3b82f6;
        }

        .item-info {
            flex: 1;
        }

        .item-name {
            font-weight: 600;
            color: #1f2937;
        }

        .item-category {
            font-size: 0.85rem;
            color: #6b7280;
        }

        .item-qty {
            background: #dbeafe;
            color: #1e40af;
            padding: 0.25rem 0.75rem;
            border-radius: 12px;
            font-weight: 600;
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

        input[type="date"] {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            font-family: inherit;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        input[type="date"]:focus {
            outline: none;
            border-color: #10b981;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
        }

        .error-text {
            color: #dc2626;
            font-size: 0.9rem;
            margin-top: 0.3rem;
        }

        .button-group {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 2px solid #e5e7eb;
        }

        .btn {
            flex: 1;
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-approve {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
        }

        .btn-approve:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
        }

        .btn-reject {
            background: #fee2e2;
            color: #991b1b;
            border: 2px solid #fecaca;
        }

        .btn-reject:hover {
            background: #fecaca;
            transform: translateY(-2px);
        }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }

        .modal.active {
            display: flex;
        }

        .modal-content {
            background: white;
            border-radius: 12px;
            padding: 2rem;
            max-width: 500px;
            width: 90%;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }

        .modal-title {
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 1rem;
            color: #1f2937;
        }

        .modal-message {
            color: #6b7280;
            margin-bottom: 1.5rem;
            line-height: 1.6;
        }

        .modal-buttons {
            display: flex;
            gap: 1rem;
        }

        .modal-btn {
            flex: 1;
            padding: 0.75rem;
            border: none;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .modal-btn-cancel {
            background: #e5e7eb;
            color: #374151;
        }

        .modal-btn-cancel:hover {
            background: #d1d5db;
        }

        .modal-btn-confirm {
            background: #dc2626;
            color: white;
        }

        .modal-btn-confirm:hover {
            background: #b91c1c;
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

            .info-grid {
                grid-template-columns: 1fr;
            }

            .button-group {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="navbar-brand">
            <a href="{{ route('petugas.dashboard') }}" style="text-decoration: none; color: inherit;">
                <h1>Aplikasi Peminjaman Alat</h1>
            </a>
        </div>
        <div class="user-section">
            <div class="user-info">
                @php
                    $__av_name = auth()->user()->name ?? 'U';
                    $__av_palette = ['#EF4444','#F97316','#F59E0B','#EAB308','#84CC16','#10B981','#06B6D4','#3B82F6','#6366F1','#8B5CF6','#EC4899','#F43F5E'];
                    $__av_idx = abs(crc32($__av_name)) % count($__av_palette);
                    $__av_color = $__av_palette[$__av_idx];
                @endphp
                <div class="user-avatar" style="background: {{ $__av_color }};">{{ strtoupper(substr($__av_name, 0, 1)) }}</div>
                <span class="user-name">{{ auth()->user()->name }}</span>
            </div>
            <form method="POST" action="/logout" style="margin:0;">
                @csrf
                <button type="submit" class="logout-button">Logout</button>
            </form>
        </div>
    </header>

    <div class="container" style="margin-top: 100px;">
        <div class="header">
            <h1>📋 Persetujuan Peminjaman</h1>
            <a href="{{ route('petugas.dashboard') }}" class="btn-back">← Kembali</a>
        </div>

        <!-- Info Peminjaman -->
        <div class="card">
            <div class="card-title">👤 Data Peminjam</div>
            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label">Nama Peminjam</div>
                    <div class="info-value">{{ $peminjaman->user->name }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Email</div>
                    <div class="info-value">{{ $peminjaman->email }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">No HP</div>
                    <div class="info-value">{{ $peminjaman->phone }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">ID Peminjaman</div>
                    <div class="info-value">#{{ str_pad($peminjaman->id_peminjaman, 4, '0', STR_PAD_LEFT) }}</div>
                </div>
            </div>
        </div>

        <!-- Daftar Alat -->
        <div class="card">
            <div class="card-title">📦 Alat Yang Dipinjam</div>
            <div class="items-list">
                @foreach($peminjaman->alat as $detail)
                    <div class="item-row">
                        <div class="item-info">
                            <div class="item-name">{{ $detail->alat->nama_alat }}</div>
                            <div class="item-category">📂 {{ $detail->alat->kategori->nama_kategori }}</div>
                        </div>
                        <div class="item-qty">{{ $detail->qty }} item</div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Form Approval -->
        <div class="card">
            <div class="card-title">✅ Persetujuan Peminjaman</div>

            <form method="POST" action="{{ route('petugas.peminjaman.setujui', ['id' => $peminjaman->id_peminjaman]) }}" id="approvalForm">
                @csrf

                <div class="form-group">
                    <label for="tgl_pengembalian">📆 Tanggal Pengembalian</label>
                    <input 
                        type="date" 
                        id="tgl_pengembalian"
                        name="tgl_pengembalian" 
                        value="{{ old('tgl_pengembalian', now()->addDays(3)->toDateString()) }}"
                        required
                    >
                    @error('tgl_pengembalian')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="button-group">
                    <button type="submit" class="btn btn-approve">✅ Setujui Peminjaman</button>
                    <button type="button" class="btn btn-reject" onclick="showRejectModal()">❌ Tolak</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Reject Confirmation Modal -->
    <div class="modal" id="rejectModal">
        <div class="modal-content">
            <div class="modal-title">⚠️ Konfirmasi Penolakan</div>
            <div class="modal-message">
                Apakah Anda yakin ingin menolak permintaan peminjaman ini? Stok alat akan dikembalikan secara otomatis.
            </div>
            <div class="modal-buttons">
                <button type="button" class="modal-btn modal-btn-cancel" onclick="closeRejectModal()">Batal</button>
                <button type="button" class="modal-btn modal-btn-confirm" onclick="submitReject()">Ya, Tolak</button>
            </div>
        </div>
    </div>

    <!-- Hidden reject form -->
    <form method="POST" action="{{ route('petugas.peminjaman.tolak', ['id' => $peminjaman->id_peminjaman]) }}" id="rejectForm" style="display: none;">
        @csrf
    </form>

    <script src="{{ asset('navbar.js') }}"></script>
    <script>
        function showRejectModal() {
            document.getElementById('rejectModal').classList.add('active');
        }

        function closeRejectModal() {
            document.getElementById('rejectModal').classList.remove('active');
        }

        function submitReject() {
            document.getElementById('rejectForm').submit();
        }

        // Validate dates on form submit
        document.getElementById('approvalForm').addEventListener('submit', function(e) {
            const tglDisetujui = document.getElementById('tgl_disetujui').value;
            const tglPengembalian = document.getElementById('tgl_pengembalian').value;

            if (tglPengembalian <= tglDisetujui) {
                e.preventDefault();
                alert('Tanggal pengembalian harus setelah tanggal persetujuan');
                return false;
            }
        });

        // Close modal when clicking outside
        document.getElementById('rejectModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeRejectModal();
            }
        });
    </script>
</body>
</html>
