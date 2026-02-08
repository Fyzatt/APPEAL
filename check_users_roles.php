<?php
// Simple script untuk cek users dan roles
require 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Console\Kernel');
$kernel->bootstrap();

use App\Models\User;

echo "=== Daftar Users di Database ===\n\n";

$users = User::all();

if ($users->count() === 0) {
    echo "❌ Tidak ada user di database!\n";
    echo "Silakan create user terlebih dahulu atau register melalui halaman registrasi.\n";
} else {
    echo "✅ Ditemukan " . $users->count() . " user:\n\n";
    
    foreach ($users as $user) {
        echo "ID: {$user->id_user}\n";
        echo "Nama: {$user->name}\n";
        echo "Username: {$user->username}\n";
        echo "Email: {$user->email}\n";
        echo "Role: " . ($user->role ?? '(NULL)') . "\n";
        echo "---\n";
    }
}
