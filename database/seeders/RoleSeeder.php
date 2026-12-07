<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        Role::firstOrCreate(
            ['nama_role' => 'Admin'],
            ['keterangan' => 'Memiliki seluruh hak akses sistem']
        );

        Role::firstOrCreate(
            ['nama_role' => 'Petugas'],
            ['keterangan' => 'Mengelola data sesuai hak akses']
        );
    }
}
