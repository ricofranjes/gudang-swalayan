<?php

namespace App\Http\Controllers\StockOpname;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\StockOpname;
use App\Models\StockOpnameItem;
use App\Models\Item;
use App\Models\Category;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class UserStockOpnameController extends Controller
{
    public function create(Request $request)
    {
        $categories = Category::all();
        $items = collect();
        if ($request->filled('category_id')) {
            $items = Item::where('category_id', $request->category_id)->get();
        }
        return view('stock_opname.user_create', compact('categories','items'));
    }

    // AJAX: return opname records by ids (JSON) for slide-in preview
    public function batchItems(Request $request)
    {
        $ids = $request->query('ids');
        if (!$ids) return response()->json(['data' => []]);
        $arr = explode(',', $ids);
        $rows = StockOpname::whereIn('id', $arr)->with('item')->get()->map(function($r){
            return [
                'id' => $r->id,
                'item' => $r->item?->nama_barang,
                'system_qty' => $r->system_qty,
                'physical_qty' => $r->physical_qty,
                'notes' => $r->notes,
            ];
        });

        return response()->json(['data' => $rows]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'nullable|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'status' => 'nullable|in:draft,submitted',
            'items' => 'required|array',
            'items.*' => 'nullable|numeric|min:0',
            'notes' => 'nullable|array',
        ]);
        $status = $request->input('status','draft');
        $createdIds = [];
        foreach ($request->items as $itemId => $physical) {
            $item = Item::find($itemId);
            $systemQty = $item?->getCurrentStock() ?? 0;

            $op = StockOpname::create([
                'item_id' => $itemId,
                'user_id' => Auth::id(),
                'system_qty' => $systemQty,
                'physical_qty' => $physical === '' ? null : $physical,
                'status' => $status,
                'notes' => $request->notes[$itemId] ?? null,
            ]);

            $createdIds[] = $op->id;
        }

        if ($status === 'submitted') {
            // notify all kepala_gudang users
            $kplUsers = User::whereHas('role', function($q){ $q->where('name','kepala_gudang'); })->get();
            $category = Category::find($request->category_id);
            $sender = Auth::user();

            foreach ($kplUsers as $k) {
                $msg = "{$sender->name} submitted stock opname (category: {$category?->name}). Review at Stok Opname page.";
                Notification::createForUserWithExtra($k->id, 'New Stock Opname submitted', $msg, 'stock_opname', $createdIds);
            }

            return redirect()->route('stock-opname.user.create')->with('success','Stock opname submitted and kepala gudang notified');
        }

        return redirect()->route('stock-opname.user.create')->with('success','Stock opname saved as draft');
    }
}
