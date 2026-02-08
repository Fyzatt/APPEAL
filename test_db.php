<?php
// Test Database Connection menggunakan Laravel

use Illuminate\Support\Facades\DB;

// Load Laravel
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== Database Connection Test ===\n\n";

try {
    // Test connection
    DB::connection()->getPdo();
    echo "✓ Database connection SUCCESS\n\n";
    
    // Get config
    $config = config('database');
    echo "Database Configuration:\n";
    echo "  Connection: " . $config['default'] . "\n";
    echo "  Host: " . config('database.connections.mysql.host') . "\n";
    echo "  Database: " . config('database.connections.mysql.database') . "\n";
    echo "  Username: " . config('database.connections.mysql.username') . "\n\n";
    
    // Check users table
    $hasTable = DB::connection()->getSchemaBuilder()->hasTable('users');
    if ($hasTable) {
        echo "✓ Table 'users' EXISTS\n\n";
        
        // Count users
        $count = DB::table('users')->count();
        echo "Total users: " . $count . "\n\n";
        
        // Show table structure
        echo "Table Columns:\n";
        $columns = DB::connection()->getSchemaBuilder()->getColumnListing('users');
        foreach ($columns as $column) {
            echo "  - " . $column . "\n";
        }
    } else {
        echo "✗ Table 'users' NOT FOUND\n";
    }
    
} catch (Exception $e) {
    echo "✗ Database connection FAILED\n";
    echo "Error: " . $e->getMessage() . "\n";
}
?>
