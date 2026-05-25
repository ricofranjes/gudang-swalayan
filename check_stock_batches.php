<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Schema;

$columns = Schema::getColumnListing('stock_batches');
echo "Columns in stock_batches:\n";
print_r($columns);

if (Schema::hasColumn('stock_batches', 'supplier_id')) {
    echo "supplier_id EXISTS\n";
} else {
    echo "supplier_id MISSING\n";
}
