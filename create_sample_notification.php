<?php

require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);

$kernel->bootstrap();

// Create sample notification
$batch = \App\Models\StockBatch::with(['item', 'item.category'])->first();

if ($batch) {
    $movement = new \App\Models\StockMovement();
    $movement->item_id = $batch->item_id;
    $movement->batch_id = $batch->id;
    $movement->type = 'out';
    $movement->quantity = 4;
    $movement->reference_type = 'expiry_deduction';
    $movement->user_id = 1; // System user
    $movement->description = 'Pengurangan stok otomatis karena barang kadaluarsa';
    $movement->stock_before = $batch->quantity_remaining + 4;
    $movement->stock_after = $batch->quantity_remaining;
    $movement->save();
    
    echo "Sample notification created successfully!\n";
    echo "Item: " . $batch->item->nama_barang . "\n";
    echo "Category: " . $batch->item->category->name . "\n";
    echo "Quantity: 4\n";
} else {
    echo "No stock batch found\n";
}
