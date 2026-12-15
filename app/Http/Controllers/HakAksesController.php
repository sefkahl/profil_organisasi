<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\Permission;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class HakAksesController extends Controller
{
    // MENGAMBIL MENU DARI SIDEBAR
    private function sidebarPermissions()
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
                    'nama_permission' => $menu['permission']
                ],
                [
                    'nama_menu' => $menu['label'],
                    'aksi' => 'view',
                ]
            );
        }

        $namaPermissions = array_column($menus, 'permission');

        return Permission::whereIn('nama_permission', $namaPermissions)
            ->orderBy('nama_menu')
            ->get();
    }

    // MENAMPILKAN DATA ROLE
    public function index()
    {
        $roles = Role::with('permissions')->withCount('users')->get();

        return view('admin.hak-akses.index', compact('roles'));
    }

    // FORM TAMBAH ROLE
    public function create()
    {
        $permissions = $this->sidebarPermissions();

        return view('admin.hak-akses.create', compact('permissions'));
    }

    // MENYIMPAN ROLE DAN MENU
    public function store(Request $request)
    {
        $permissions = $this->sidebarPermissions();

        $allowedIds = $permissions->pluck('id')->all();

        $request->validate([
            'nama_role' => 'required|string|max:255|unique:roles,nama_role',
            'keterangan' => 'nullable|string',
            'permissions' => 'nullable|array',
            'permissions.*' => [
                'integer',
                Rule::in($allowedIds),
            ],
        ]);

        $role = Role::create([
            'nama_role' => $request->nama_role,
            'keterangan' => $request->keterangan,
        ]);

        $role->permissions()->sync($request->permissions ?? []);

        return redirect()->route('hak-akses.index')
            ->with('success', 'Role dan hak akses berhasil ditambahkan!');
    }

    // FORM EDIT ROLE DAN PERMISSION
    public function edit($id)
    {
        $role = Role::with('permissions')->findOrFail($id);

        $permissions = $this->sidebarPermissions();

        return view('admin.hak-akses.edit', compact('role', 'permissions'));
    }

    // MEMPERBARUI ROLE DAN PERMISSION
    public function update(Request $request, $id)
    {
        $role = Role::findOrFail($id);

        $permissions = $this->sidebarPermissions();

        $allowedIds = $permissions->pluck('id')->all();

        $request->validate([
            'nama_role' => 'required|string|max:255|unique:roles,nama_role,' . $id,
            'keterangan' => 'nullable|string',
            'permissions' => 'nullable|array',
            'permissions.*' => [
                'integer',
                Rule::in($allowedIds),
            ],
        ]);

        $role->update([
            'nama_role' => $request->nama_role,
            'keterangan' => $request->keterangan,
        ]);

        $role->permissions()->sync($request->permissions ?? []);

        return redirect()->route('hak-akses.index')
            ->with('success', 'Role dan hak akses berhasil diperbarui!');
    }

    // MENGHAPUS ROLE
    public function destroy($id)
    {
        $role = Role::findOrFail($id);

        if ($role->id == 6) {
            return redirect()->route('hak-akses.index')
                ->with('error', 'Role Ini  tidak boleh dihapus!');
        }
        $digunakan = \App\Models\User::where('role_id', $role->id)->exists();

        if ($digunakan) {
            return redirect()->route('hak-akses.index')
                ->with('error', 'Role tidak bisa dihapus karena sedang digunakan oleh pengguna!');
        }

        $role->delete();

        return redirect()->route('hak-akses.index')
            ->with('success', 'Role berhasil dihapus!');
    }
}
