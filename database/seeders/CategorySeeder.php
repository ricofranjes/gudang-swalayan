<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Makanan', 'code' => 'MKN'],
            ['name' => 'Minuman', 'code' => 'MNM'],
            ['name' => 'Snack', 'code' => 'SNK'],
            ['name' => 'Rokok', 'code' => 'RKK'],
            ['name' => 'Obat-obatan', 'code' => 'OBT'],
            ['name' => 'Kosmetik', 'code' => 'KSM'],
            ['name' => 'Pembersih', 'code' => 'PNR'],
            ['name' => 'Alat Tulis', 'code' => 'ATL'],
            ['name' => 'Elektronik', 'code' => 'ELK'],
            ['name' => 'Pakaian', 'code' => 'PKN'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
