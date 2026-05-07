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
        $role = Role::where('name', 'kepala_gudang')->first();
        if (!$role) {
            $role = Role::create(['name' => 'kepala_gudang', 'display_name' => 'Kepala Gudang']);
        }

        // Create or update kepala_gudang user
        User::updateOrCreate(
            ['email' => 'kepala_gudang@example.com'],
            [
                'name' => 'Kepala Gudang',
                'password' => Hash::make('Secret123!'),
                'role_id' => $role->id,
                'is_active' => 1,
            ]
        );
    }
}
