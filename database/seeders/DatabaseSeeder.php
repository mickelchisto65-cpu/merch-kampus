<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Akun admin untuk praktikum (is_admin = true)
        $admin = User::updateOrCreate(
            ['email' => 'admin@merch.test'],
            ['name' => 'Admin Merch', 'password' => 'password'],
        );
        $admin->forceFill(['is_admin' => true])->save();

        // Akun staf untuk praktikum (is_admin = false)
        $staf = User::updateOrCreate(
            ['email' => 'staf@merch.test'],
            ['name' => 'Staf Merch', 'password' => 'password'],
        );
        $staf->forceFill(['is_admin' => false])->save();

        $this->call(ProductSeeder::class);
    }
}