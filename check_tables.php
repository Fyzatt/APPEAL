<?php
require 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Console\Kernel');
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

echo "=== Check Database Tables ===\n\n";

$tables = DB::select("SELECT TABLE_NAME FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA = ?", [env('DB_DATABASE')]);

echo "Tables in database:\n";
foreach ($tables as $table) {
    echo "  - " . $table->TABLE_NAME . "\n";
}

echo "\n=== Check Specific Tables ===\n";
echo "sessions table exists: " . (Schema::hasTable('sessions') ? "✓ YES" : "✗ NO") . "\n";
echo "users table exists: " . (Schema::hasTable('users') ? "✓ YES" : "✗ NO") . "\n";
