<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Peminjaman - Aplikasi Peminjaman Alat</title>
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
            padding-top: 80px;
        }

        .container {
            max-width: 1000px;
            margin: 2rem auto;
            padding: 2rem;
            flex: 1;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .header h1 {
            font-size: 2rem;
            color: white;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .breadcrumb-btn {
            padding: 0.6rem 1.2rem;
            background: white;
            color: #667eea;
            text-decoration: none;
            border-radius: 6px;
            border: 2px solid white;
            transition: all 0.3s ease;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
        }

        .breadcrumb-btn:hover {
            background: rgba(255, 255, 255, 0.9);
            color: #764ba2;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(255, 255, 255, 0.3);
        }

        .table-container {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
        }

        th {
            padding: 1rem;
            text-align: left;
            font-weight: 600;
            border-bottom: 2px solid #e5e7eb;
        }

        td {
            padding: 1rem;
            border-bottom: 1px solid #e5e7eb;
        }

        tbody tr:hover {
            background: #f9fafb;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        .status-badge {
            display: inline-block;
            padding: 0.35rem 0.75rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            text-align: center;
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

        .btn-detail {
            padding: 0.5rem 1rem;
            background: #3b82f6;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 0.9rem;
            font-weight: 600;
        }

        .btn-detail:hover {
            background: #2563eb;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(59, 130, 246, 0.3);
        }

        .empty-state {
            text-align: center;
            padding: 3rem 2rem;
            background: white;
            border-radius: 12px;
            color: #6b7280;
        }

                .table-container {
                    background: white;
                    border-radius: 12px;
                    overflow: hidden;
                    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
                }

                table {
                    width: 100%;
                    border-collapse: collapse;
                }

                thead {
                    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                    color: white;
                }

                th {
                    padding: 1rem;
                    text-align: left;
                    font-weight: 600;
                    border-bottom: 2px solid #764ba2;
                }

                td {
                    padding: 1rem;
                    border-bottom: 1px solid #e5e7eb;
                }

                tbody tr:hover {
                    background: #f9fafb;
                }

                tbody tr:last-child td {
                    border-bottom: none;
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

            table {
                font-size: 0.85rem;
            }

            th, td {
                padding: 0.75rem 0.5rem;
            }

            .btn-detail {
                padding: 0.4rem 0.8rem;
                font-size: 0.8rem;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="navbar-container">
            <div class="navbar-brand">
                <a href="{{ route('dashboard') }}" style="text-decoration: none; color: inherit;">
                    <h1>Aplikasi Peminjaman Alat</h1>
                </a>
            </div>
            
            <div class="navbar-menu">
                <a href="{{ route('dashboard') }}" class="nav-link">Dashboard</a>
                <a href="{{ route('alat.kategori') }}" class="nav-link">Daftar Alat</a>
                <a href="{{ route('peminjaman.index') }}" class="nav-link active">Riwayat Peminjaman</a>
            </div>
            
            <div class="navbar-user">
                <div class="user-info">
                    <div class="user-avatar">
                        @php
                            $__av_name = optional(auth()->user())->name ?? 'U';
                            $__av_palette = ['#EF4444','#F97316','#F59E0B','#EAB308','#84CC16','#10B981','#06B6D4','#3B82F6','#6366F1','#8B5CF6','#EC4899','#F43F5E'];
                            $__av_idx = abs(crc32($__av_name)) % count($__av_palette);
                            $__av_color = $__av_palette[$__av_idx];
                        @endphp
                        <div class="user-avatar" style="background: {{ $__av_color }};">
                            {{ strtoupper(substr(optional(auth()->user())->name ?? 'U', 0, 1)) }}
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
        <div class="header">
            <h1>📋 Riwayat Peminjaman</h1>
            <a href="{{ route('alat.kategori') }}" class="breadcrumb-btn">← Kembali</a>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                ✅ {{ session('success') }}
            </div>
        @endif

        @if($peminjaman->isEmpty())
            <div class="empty-state">
                <h3>Belum Ada Permintaan Peminjaman</h3>
                <p>Mulai meminjam alat dengan mengklik tombol "Daftar Alat"</p>
            </div>
        @else
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID Peminjaman</th>
                            <th>Tanggal Permintaan</th>
                            <th>Status</th>
                            <th>Tanggal Kembali</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($peminjaman as $item)
                            <tr>
                                <td>
                                    <strong>#{{ str_pad($item->id_peminjaman, 4, '0', STR_PAD_LEFT) }}</strong>
                                </td>
                                <td>
                                    {{ $item->created_at ? $item->created_at->format('d/m/Y') : '-' }}
                                </td>
                                <td>
                                    <span class="status-badge status-{{ strtolower($item->status) }}">
                                        @switch($item->status)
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
                                                {{ ucfirst($item->status) }}
                                        @endswitch
                                    </span>
                                </td>
                                <td>
                                    {{ $item->tgl_pengembalian ? $item->tgl_pengembalian : '-' }}
                                </td>
                                <td>
                                    <a href="{{ route('peminjaman.detail', ['id' => $item->id_peminjaman]) }}" class="btn-detail">
                                        Lihat Detail
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <script src="{{ asset('navbar.js') }}"></script>
</body>
</html>
