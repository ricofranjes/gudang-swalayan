<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Schema;

echo "Columns in items:\n";
print_r(Schema::getColumnListing('items'));

echo "\nColumns in stock_batches:\n";
print_r(Schema::getColumnListing('stock_batches'));
