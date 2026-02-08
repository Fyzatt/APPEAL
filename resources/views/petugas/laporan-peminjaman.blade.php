<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Peminjaman - {{ $peminjaman->id_peminjaman }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            background: white;
            padding: 20px;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border: 1px solid #ddd;
        }

        .header {
            border-bottom: 2px solid #667eea;
            padding-bottom: 20px;
            margin-bottom: 30px;
            text-align: center;
        }

        .header h1 {
            color: #667eea;
            margin-bottom: 5px;
            font-size: 1.8rem;
        }

        .header p {
            color: #666;
            font-size: 0.95rem;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 30px;
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
        }

        .info-group {
            display: flex;
            flex-direction: column;
        }

        .info-label {
            font-weight: 600;
            color: #667eea;
            font-size: 0.85rem;
            text-transform: uppercase;
            margin-bottom: 5px;
        }

        .info-value {
            color: #333;
            font-size: 1rem;
        }

        .section-title {
            background: #667eea;
            color: white;
            padding: 12px 15px;
            margin: 20px 0 15px 0;
            border-radius: 4px;
            font-weight: 600;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background: #f0f0f0;
            font-weight: 600;
            color: #333;
        }

        tr:last-child td {
            border-bottom: none;
        }

        .total-row {
            background: #f8f9fa;
            font-weight: 600;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .status-dipinjam {
            background: #fff3cd;
            color: #856404;
        }

        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            text-align: right;
            color: #666;
            font-size: 0.9rem;
        }

        .button-group {
            margin-top: 30px;
            text-align: center;
            display: none;
        }

        .btn {
            padding: 10px 20px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 600;
            margin: 0 5px;
        }

        .btn:hover {
            background: #5568d3;
        }

        .btn-print {
            background: #10b981;
        }

        .btn-print:hover {
            background: #059669;
        }

        .print-button {
            display: block;
        }

        @media print {
            body {
                padding: 0;
            }

            .container {
                border: none;
                padding: 0;
            }

            .button-group {
                display: none !important;
            }

            .print-button {
                display: none;
            }
        }

        @media (max-width: 768px) {
            .info-grid {
                grid-template-columns: 1fr;
            }

            .container {
                padding: 15px;
            }

            table {
                font-size: 0.9rem;
            }

            th, td {
                padding: 8px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>📋 Laporan Peminjaman Alat</h1>
            <p>Aplikasi Manajemen Peminjaman Alat</p>
        </div>

        <!-- Info Peminjaman -->
        <div class="info-grid">
            <div class="info-group">
                <span class="info-label">ID Peminjaman</span>
                <span class="info-value">#{{ $peminjaman->id_peminjaman }}</span>
            </div>
            <div class="info-group">
                <span class="info-label">Status</span>
                <span class="info-value">
                    <span class="status-badge status-dipinjam">{{ ucfirst($peminjaman->status) }}</span>
                </span>
            </div>
            <div class="info-group">
                <span class="info-label">Nama Peminjam</span>
                <span class="info-value">{{ $peminjaman->user->name }}</span>
            </div>
            <div class="info-group">
                <span class="info-label">Email</span>
                <span class="info-value">{{ $peminjaman->email }}</span>
            </div>
            <div class="info-group">
                <span class="info-label">Nomor Telepon</span>
                <span class="info-value">{{ $peminjaman->phone }}</span>
            </div>
            <div class="info-group">
                <span class="info-label">Petugas Penangani</span>
                <span class="info-value">{{ $peminjaman->petugas->name ?? '-' }}</span>
            </div>
            <div class="info-group">
                <span class="info-label">Tanggal Disetujui</span>
                <span class="info-value">{{ $peminjaman->tgl_disetujui ? \Carbon\Carbon::parse($peminjaman->tgl_disetujui)->format('d/m/Y') : '-' }}</span>
            </div>
            <div class="info-group">
                <span class="info-label">Tanggal Pengembalian (Rencana)</span>
                <span class="info-value">{{ $peminjaman->tgl_pengembalian ? \Carbon\Carbon::parse($peminjaman->tgl_pengembalian)->format('d/m/Y') : '-' }}</span>
            </div>
        </div>

        <!-- Daftar Alat -->
        <div class="section-title">📦 Detail Alat yang Dipinjam</div>
        <table>
            <thead>
                <tr>
                    <th style="width: 40px;">No</th>
                    <th>Nama Alat</th>
                    <th>Kategori</th>
                    <th style="width: 80px;">Jumlah</th>
                </tr>
            </thead>
            <tbody>
                @foreach($peminjaman->alat as $key => $detail)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td><strong>{{ $detail->alat->nama_alat }}</strong></td>
                        <td>{{ $detail->alat->kategori->nama_kategori ?? '-' }}</td>
                        <td>{{ $detail->qty }} unit</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Footer -->
        <div class="footer">
            <p>Laporan dicetak pada: {{ now()->format('d/m/Y H:i:s') }}</p>
        </div>

        <!-- Print Button -->
        <div class="button-group">
            <button class="btn btn-print" onclick="window.print()">🖨️ Cetak Laporan</button>
            <button class="btn" onclick="window.close()">Tutup</button>
        </div>
    </div>

    <script>
        // Auto print on page load (optional)
        // Uncomment jika ingin auto print saat halaman dibuka
        // window.print();
    </script>
</body>
</html>
