<?php

require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);

$kernel->bootstrap();

$columns = Schema::getColumnListing('stock_movements');

echo "Columns in stock_movements table:\n";
foreach ($columns as $column) {
    echo "- $column\n";
}
