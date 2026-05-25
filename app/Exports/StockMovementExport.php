<?php

namespace App\Exports;

use App\Models\StockMovement;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class StockMovementExport implements FromCollection, WithHeadings, WithMapping
{
    protected $startDate;
    protected $endDate;
    protected $type;

    public function __construct($startDate = null, $endDate = null, $type = null)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->type = $type;
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        $query = StockMovement::with(['item', 'user']);

        if ($this->startDate) {
            $query->whereDate('created_at', '>=', $this->startDate);
        }

        if ($this->endDate) {
            $query->whereDate('created_at', '<=', $this->endDate);
        }

        if ($this->type) {
            $query->where('type', $this->type);
        }

        $movements = $query->orderBy('created_at', 'desc')->get();

        return $movements->groupBy(function($m) {
            $refId = $m->reference_id ?? 'no-ref';
            $refType = $m->reference_type ?? 'no-type';
            $time = $m->created_at->format('Y-m-d H:i');
            return "{$m->item_id}_{$m->type}_{$refType}_{$refId}_{$m->user_id}_{$time}";
        })->map(function($group) {
            $first = $group->sortBy('created_at')->first();
            $last = $group->sortBy('created_at')->last();
            $merged = clone $first;
            $merged->quantity = $group->sum('quantity');
            $merged->stock_before = $first->stock_before;
            $merged->stock_after = $last->stock_after;
            return $merged;
        })->values();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Tanggal',
            'Nama Barang',
            'Kode Barang',
            'Tipe',
            'Jumlah',
            'Stok Sebelum',
            'Stok Sesudah',
            'Deskripsi',
            'User',
        ];
    }

    public function map($movement): array
    {
        return [
            $movement->id,
            $movement->created_at->format('d/m/Y H:i'),
            $movement->item ? $movement->item->nama_barang : '-',
            $movement->item ? $movement->item->kode_barang : '-',
            $movement->type === 'in' ? 'Masuk' : 'Keluar',
            $movement->quantity,
            $movement->stock_before,
            $movement->stock_after,
            $movement->description ?? '-',
            $movement->user ? $movement->user->name : '-',
        ];
    }
}
