<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $userData = [
            [
                'username' => 'admin',
                'email' => 'admin@gmail.com',
                'role' => 'admin',
                'status' => 'aktif',
                'password' => bcrypt('admin'),
            ],
            [
                'username' => 'petugas',
                'email' => 'petugas@gmail.com',
                'role' => 'petugas',
                'status' => 'aktif',
                'password' => bcrypt('petugas'),
            ],
            [
                'username' => 'sevka',
                'email' => 'sevka@gmail.com',
                'role' => 'admin',
                'status' => 'aktif',
                'password' => bcrypt('admin123'),
            ],
        ];

        foreach ($userData as $key => $val) {
            User::updateOrCreate(
                ['email' => $val['email']],
                $val
            );
        }
    }
}
