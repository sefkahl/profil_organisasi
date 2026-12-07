<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Permission;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $menus = [];

        foreach (config('sidebar', []) as $item) {

            if (isset($item['permission'])) {
                $menus[] = $item;
            }

            foreach ($item['children'] ?? [] as $child) {
                if (isset($child['permission'])) {
                    $menus[] = $child;
                }
            }
        }

        foreach ($menus as $menu) {
            Permission::updateOrCreate(
                [
                    'nama_permission' => $menu['permission'],
                ],
                [
                    'nama_menu' => $menu['label'],
                    'aksi' => 'view',
                ]
            );
        }
    }
}
