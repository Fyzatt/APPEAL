<?php
require_once 'bootstrap/app.php';

$app = require_once 'bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Peminjaman;
use App\Models\User;

// Get pending peminjaman
$peminjaman = Peminjaman::where('status', 'pending')
    ->with(['user', 'alat.alat', 'petugas'])
    ->first();

if ($peminjaman) {
    echo "=== TEST APPROVAL FLOW ===\n\n";
    echo "Peminjaman ID: " . $peminjaman->id_peminjaman . "\n";
    echo "Peminjam: " . $peminjaman->user->name . "\n";
    echo "Email: " . $peminjaman->email . "\n";
    echo "Phone: " . $peminjaman->phone . "\n";
    echo "Status: " . $peminjaman->status . "\n";
    echo "Created: " . ($peminjaman->created_at ? $peminjaman->created_at->format('d/m/Y H:i') : '-') . "\n";
    echo "\nAlat yang dipinjam:\n";
    
    foreach ($peminjaman->alat as $detail) {
        echo "  - " . $detail->alat->nama_alat . " (Qty: " . $detail->qty . ", ID Alat: " . $detail->id_alat . ")\n";
    }
    
    echo "\n✅ DATA READY FOR APPROVAL\n";
    echo "Visit: /petugas/peminjaman/" . $peminjaman->id_peminjaman . "/approval\n";
} else {
    echo "❌ No pending peminjaman found\n";
}
