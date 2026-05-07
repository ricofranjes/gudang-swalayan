<?php

namespace App\Helpers;

use App\Models\StockMovement;
use App\Models\Item;

class StockHelper
{
    public static function recordMovement($itemId, $type, $quantity, $description = null, $referenceType = null, $referenceId = null)
    {
        $item = Item::findOrFail($itemId);
        $user = auth()->user();
        
        $stockBefore = $item->stok;
        $stockAfter = $type == 'in' ? $stockBefore + $quantity : $stockBefore - $quantity;
        
        // Update stok item
        $item->update(['stok' => $stockAfter]);
        
        // Record movement
        StockMovement::create([
            'item_id' => $itemId,
            'type' => $type,
            'qty' => $quantity,
            'stock_before' => $stockBefore,
            'stock_after' => $stockAfter,
            'note' => $description,
            'description' => $description,
            'reference_type' => $referenceType,
            'reference_id' => $referenceId,
            'user_id' => $user->id,
        ]);
        
        return $stockAfter;
    }
}
