<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Pengembalian - {{ $pengembalian->peminjaman->id_peminjaman }}</title>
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
            border-bottom: 2px solid #10b981;
            padding-bottom: 20px;
            margin-bottom: 30px;
            text-align: center;
        }

        .header h1 {
            color: #10b981;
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
            color: #10b981;
            font-size: 0.85rem;
            text-transform: uppercase;
            margin-bottom: 5px;
        }

        .info-value {
            color: #333;
            font-size: 1rem;
        }

        .section-title {
            background: #10b981;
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

        .status-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .status-tepat {
            background: #d1fae5;
            color: #065f46;
        }

        .status-terlambat {
            background: #fee2e2;
            color: #991b1b;
        }

        .summary-box {
            background: #f0fdf4;
            border-left: 4px solid #10b981;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 4px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            font-size: 1rem;
        }

        .summary-row:last-child {
            margin-bottom: 0;
        }

        .summary-label {
            font-weight: 500;
            color: #333;
        }

        .summary-value {
            font-weight: 700;
            color: #10b981;
        }

        .alert-box {
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 20px;
            font-weight: 500;
        }

        .alert-warning {
            background: #fffbeb;
            color: #92400e;
            border-left: 4px solid #f59e0b;
        }

        .alert-success {
            background: #d1fae5;
            color: #065f46;
            border-left: 4px solid #10b981;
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
            background: #10b981;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 600;
            margin: 0 5px;
        }

        .btn:hover {
            background: #059669;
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
            <h1>📋 Laporan Pengembalian Alat</h1>
            <p>Aplikasi Manajemen Peminjaman Alat</p>
        </div>

        <!-- Info Pengembalian -->
        <div class="info-grid">
            <div class="info-group">
                <span class="info-label">ID Peminjaman</span>
                <span class="info-value">#{{ $pengembalian->peminjaman->id_peminjaman }}</span>
            </div>
            <div class="info-group">
                <span class="info-label">ID Pengembalian</span>
                <span class="info-value">#{{ $pengembalian->id_pengembalian }}</span>
            </div>
            <div class="info-group">
                <span class="info-label">Nama Peminjam</span>
                <span class="info-value">{{ $pengembalian->peminjaman->user->name }}</span>
            </div>
            <div class="info-group">
                <span class="info-label">Email</span>
                <span class="info-value">{{ $pengembalian->peminjaman->email }}</span>
            </div>
            <div class="info-group">
                <span class="info-label">Tanggal Pengembalian (Rencana)</span>
                <span class="info-value">{{ \Carbon\Carbon::parse($pengembalian->peminjaman->tgl_pengembalian)->format('d/m/Y') }}</span>
            </div>
            <div class="info-group">
                <span class="info-label">Tanggal Dikembalikan (Aktual)</span>
                <span class="info-value">{{ \Carbon\Carbon::parse($pengembalian->tanggal_kembali)->format('d/m/Y H:i') }}</span>
            </div>
        </div>

        <!-- Status Pengembalian -->
        @php
            $tglDitentukan = \Carbon\Carbon::parse($pengembalian->peminjaman->tgl_pengembalian);
            $tglDikembalikan = \Carbon\Carbon::parse($pengembalian->tanggal_kembali);
            $isTepat = $tglDikembalikan->lte($tglDitentukan);
            $hariTerlambat = $tglDikembalikan->diffInDays($tglDitentukan);
        @endphp

        @if($isTepat)
            <div class="alert-box alert-success">
                ✅ Pengembalian Tepat Waktu - Alat dikembalikan sesuai jadwal
            </div>
        @else
            <div class="alert-box alert-warning">
                ⚠️ Pengembalian Terlambat - Alat dikembalikan {{ $hariTerlambat }} hari setelah jadwal
            </div>
        @endif

        <!-- Detail Alat Dikembalikan -->
        <div class="section-title">📦 Detail Alat yang Dikembalikan</div>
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
                @forelse($pengembalian->detail as $key => $detail)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td><strong>{{ $detail->alat->nama_alat }}</strong></td>
                        <td>{{ $detail->alat->kategori->nama_kategori ?? '-' }}</td>
                        <td>{{ $detail->qty }} unit</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align: center; color: #999;">Tidak ada data pengembalian alat</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <!-- Summary -->
        <div class="summary-box">
            <div class="summary-row">
                <span class="summary-label">Status Keterlambatan:</span>
                <span class="summary-value">
                    @if($isTepat)
                        ✅ Tepat Waktu
                    @else
                        ⚠️ Terlambat {{ $hariTerlambat }} Hari
                    @endif
                </span>
            </div>
            <div class="summary-row">
                <span class="summary-label">Denda (jika ada):</span>
                <span class="summary-value">Rp {{ number_format($pengembalian->denda ?? 0, 0, ',', '.') }}</span>
            </div>
            <div class="summary-row">
                <span class="summary-label">Petugas Penangani:</span>
                <span class="summary-value">{{ $pengembalian->peminjaman->petugas->name ?? '-' }}</span>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p>Laporan dicetak pada: {{ now()->format('d/m/Y H:i:s') }}</p>
        </div>

        <!-- Print Button -->
        <div class="button-group">
            <button class="btn" onclick="window.print()">🖨️ Cetak Laporan</button>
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
