<?php
require 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Console\Kernel');
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

echo "=== Test Dashboard Access ===\n\n";

// Get user
$user = User::find(2);

if (!$user) {
    echo "❌ User tidak ditemukan\n";
    exit;
}

echo "User: " . $user->name . " (Role: " . $user->role . ")\n\n";

// Simulate Auth
Auth::loginUsingId($user->id_user, false);

if (Auth::check()) {
    echo "✓ Auth Check: " . Auth::check() . "\n";
    echo "✓ Authenticated User: " . Auth::user()->name . "\n";
    echo "✓ User Role: " . Auth::user()->role . "\n";
    
    // Call controller method directly
    $controller = new \App\Http\Controllers\Admin\DashboardController();
    
    try {
        echo "\n=== Calling Dashboard Index ===\n";
        $response = $controller->index();
        echo "✓ Controller returned without error\n";
        echo "Response type: " . get_class($response) . "\n";
    } catch (\Exception $e) {
        echo "❌ Error: " . $e->getMessage() . "\n";
        echo "Error type: " . get_class($e) . "\n";
    }
} else {
    echo "❌ Auth Check Failed\n";
}
