<?php

require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);

$kernel->bootstrap();

$users = \App\Models\User::all();

echo "Available users:\n";
foreach ($users as $user) {
    echo "ID: {$user->id}, Name: {$user->name}\n";
}
