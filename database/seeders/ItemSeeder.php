<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Item;
use App\Models\Category;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        $kategori1 = Category::firstOrCreate(['name' => 'Alat Tulis']);
        $kategori2 = Category::firstOrCreate(['name' => 'Elektronik']);

        Item::firstOrCreate(
            ['kode_barang' => 'BRG-001'],
            [
                'category_id' => $kategori1->id,
                'nama_barang' => 'Pulpen Snowman',
                'barcode' => '12345678901',
                'satuan' => 'Pcs',
                'supplier' => 'PT ATK Maju'
            ]
        );

        Item::firstOrCreate(
            ['kode_barang' => 'BRG-002'],
            [
                'category_id' => $kategori1->id,
                'nama_barang' => 'Kertas A4',
                'barcode' => '12345678902',
                'satuan' => 'Rim',
                'supplier' => 'PT ATK Maju'
            ]
        );

        Item::firstOrCreate(
            ['kode_barang' => 'BRG-003'],
            [
                'category_id' => $kategori2->id,
                'nama_barang' => 'Mouse Logitech',
                'barcode' => '12345678903',
                'satuan' => 'Pcs',
                'supplier' => 'PT Elektronik Jaya'
            ]
        );
    }
}
