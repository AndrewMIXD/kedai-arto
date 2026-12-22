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
        $admin = User::firstOrCreate(['email' => 'admin@kedaiarto.test'], [
            'name' => 'Admin Kedai Arto',
            'password' => 'password',
            'role' => 'admin',
        ]);

        // PIN untuk layar /kasir (khusus data contoh)
        if (! $admin->pin) {
            $admin->update(['pin' => '123456']);
        }
    }
}
