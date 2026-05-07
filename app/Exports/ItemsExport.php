<?php

namespace App\Exports;

use App\Models\Item;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class ItemsExport implements FromCollection, WithHeadings, WithMapping, WithColumnFormatting
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Item::with('category')->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Kode Barang',
            'Nama Barang',
            'Barcode',
            'Satuan',
            'Kategori',
            'Supplier',
            'Stok Saat Ini',
        ];
    }

    public function map($item): array
    {
        try {
            $stock = $item->getCurrentStock();
        } catch (\Exception $e) {
            $stock = 0;
        }

        return [
            $item->id,
            $item->kode_barang,
            $item->nama_barang,
            $item->barcode,
            $item->satuan,
            $item->category ? $item->category->name : '-',
            $item->supplier ?? '-',
            $stock,
        ];
    }

    public function columnFormats(): array
    {
        return [
            'A' => NumberFormat::FORMAT_NUMBER,
            'H' => NumberFormat::FORMAT_NUMBER,
        ];
    }
}
