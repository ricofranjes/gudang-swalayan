<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Role; // pastikan ini ada

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
{
    Role::create([
        'name' => 'kepala_gudang',
        'display_name' => 'Kepala Gudang'
    ]);
    
    Role::create([
        'name' => 'staf_gudang',
        'display_name' => 'Staf Gudang'
    ]);

    Role::create([
        'name' => 'pegawai',
        'display_name' => 'Pegawai'
    ]);
}
}
