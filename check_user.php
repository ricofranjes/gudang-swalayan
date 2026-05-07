<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Check users and their roles
$users = \App\Models\User::with('role')->get();

echo "=== USERS AND ROLES ===\n";
foreach ($users as $user) {
    echo "Name: {$user->name}\n";
    echo "Email: {$user->email}\n";
    echo "Role ID: {$user->role_id}\n";
    echo "Role Name: " . ($user->role ? $user->role->name : 'NULL') . "\n";
    echo "Role Display: " . ($user->role ? $user->role->display_name : 'NULL') . "\n";
    echo "Is Kepala Gudang: " . ($user->isKepalaGudang() ? 'YES' : 'NO') . "\n";
    echo "Is User Biasa: " . ($user->isUserBiasa() ? 'YES' : 'NO') . "\n";
    echo "-------------------\n";
}
