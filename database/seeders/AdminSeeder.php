<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@sewasini.com'],
            [
                'name' => 'Admin SewaSini',
                'phone' => '080000000000',
                'jenis_akun' => 'admin',
                'password' => 'AdminSewaSini123!',
            ]
        );
    }
}
