<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Akun admin untuk login. firstOrCreate: aman dijalankan ulang.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@kameraku.com'],
            [
                'name' => 'Admin KameraKu',
                'password' => Hash::make('admin123'),
            ]
        );
    }
}
