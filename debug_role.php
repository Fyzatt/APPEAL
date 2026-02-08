<?php
require 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Console\Kernel');
$kernel->bootstrap();

use App\Models\User;

echo "=== Debug User dan Role ===\n\n";

$user = User::find(2);

if (!$user) {
    echo "User dengan ID 2 tidak ditemukan!\n";
} else {
    echo "User Found:\n";
    echo "  ID: " . $user->id_user . "\n";
    echo "  Name: " . $user->name . "\n";
    echo "  Role: " . ($user->role ?? 'NULL') . "\n";
    echo "  Role type: " . gettype($user->role) . "\n";
    
    // Test condition
    echo "\n=== Test Conditions ===\n";
    if ($user->role === 'admin') {
        echo "✓ Kondisi: role === 'admin' = TRUE\n";
    } else {
        echo "✗ Kondisi: role === 'admin' = FALSE\n";
    }
    
    if ($user->role === 'petugas') {
        echo "✓ Kondisi: role === 'petugas' = TRUE\n";
    } else {
        echo "✗ Kondisi: role === 'petugas' = FALSE\n";
    }
    
    if ($user->role === 'peminjam') {
        echo "✓ Kondisi: role === 'peminjam' = TRUE\n";
    } else {
        echo "✗ Kondisi: role === 'peminjam' = FALSE\n";
    }
}
