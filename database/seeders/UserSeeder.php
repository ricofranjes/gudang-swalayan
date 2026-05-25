<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ensure role exists
        $roleKepala = Role::firstOrCreate(
            ['name' => 'kepala_gudang'],
            ['display_name' => 'Kepala Gudang']
        );
        $roleStaf = Role::firstOrCreate(
            ['name' => 'staf_gudang'],
            ['display_name' => 'Staf Gudang']
        );
        $rolePegawai = Role::firstOrCreate(
            ['name' => 'pegawai'],
            ['display_name' => 'Pegawai']
        );

        // Create or update kepala_gudang user
        User::updateOrCreate(
            ['email' => 'kepala_gudang@example.com'],
            [
                'name' => 'Kepala Gudang',
                'password' => Hash::make('Secret123!'),
                'role_id' => $roleKepala->id,
                'is_active' => 1,
            ]
        );

        // Create or update staf_gudang user
        User::updateOrCreate(
            ['email' => 'staf_gudang@example.com'],
            [
                'name' => 'Staf Gudang',
                'password' => Hash::make('Secret123!'),
                'role_id' => $roleStaf->id,
                'is_active' => 1,
            ]
        );

        // Create or update pegawai user
        User::updateOrCreate(
            ['email' => 'pegawai@example.com'],
            [
                'name' => 'Pegawai',
                'password' => Hash::make('Secret123!'),
                'role_id' => $rolePegawai->id,
                'is_active' => 1,
            ]
        );
    }
}
