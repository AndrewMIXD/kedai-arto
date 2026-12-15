<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::firstOrCreate(['email' => 'admin@kedaiarto.test'], [
            'name' => 'Admin Kedai Arto',
            'password' => 'password',
            'role' => 'admin',
        ]);

        User::firstOrCreate(['email' => 'kasir@kedaiarto.test'], [
            'name' => 'Kasir Kedai Arto',
            'password' => 'password',
            'role' => 'kasir',
        ]);
    }
}
