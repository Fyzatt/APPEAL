<?php
require __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "\n=== Users di Database ===\n\n";
$users = \App\Models\User::all();

if ($users->count() > 0) {
    foreach ($users as $user) {
        echo "ID: " . $user->id_user . "\n";
        echo "Nama: " . $user->name . "\n";
        echo "Username: " . $user->username . "\n";
        echo "Email: " . $user->email . "\n";
        echo "Role: " . $user->role . "\n";
        echo "---\n";
    }
} else {
    echo "Tidak ada user di database\n";
}
?>
