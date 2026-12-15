<?php
namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller

{
    public function index()
    {
       $user = User::with('roleData')
        ->when(auth()->user()->role_id != 6, function ($query) {
            $query->where('role_id', '!=', 6);
        })
            ->get();
        return view('admin.user.index', compact('user'));
    }
    public function create()
    {
        $roles = Role::when(auth()->user()->role_id != 6, function ($query) {
        $query->where('id', '!=', 6);
    })
            ->orderBy('nama_role', 'asc')
            ->get();

        return view('admin.user.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'username'              => 'required',
            'email'                 => 'required|email|unique:users,email',
            'password'              => 'required|min:4|confirmed',
            'role_id'               => 'required|exists:roles,id',
        ], [
            'username.required'     => 'Username wajib diisi!',
            'email.required'        => 'Email wajib diisi!',
            'email.email'           => 'Format email tidak valid!',
            'email.unique'          => 'Email sudah digunakan!',
            'password.required'     => 'Password wajib diisi!',
            'password.min'          => 'Password minimal 4 karakter!',
            'password.confirmed'    => 'Konfirmasi password tidak cocok!',
            'role_id.required'      => 'Role wajib dipilih!',
            'role_id.exists'        => 'Role tidak valid!',
        ]);
        try {
            User::create([
                'username'          => $request->username,
                'email'             => $request->email,
                'password'          => Hash::make($request->password),
                'role_id'           => $request->role_id,
                'status'            => 'aktif',
            ]);

            return redirect()->route('user.index')
                ->with('success', 'User Berhasil Ditambahkan!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'User Gagal Ditambahkan!')
                ->withInput();
        }
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        $roles = Role::when(auth()->user()->role_id != 6, function ($query) {
        $query->where('id', '!=', 6);
    })
            ->orderBy('nama_role', 'asc')
            ->get();

        return view('admin.user.edit', compact('user', 'roles'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'username'                      => 'required',
            'email'                         => 'required|email|unique:users,email,' . $id,
            'role_id'                       => 'required|exists:roles,id',
            'password_lama'                 => 'nullable|required_with:password,password_confirmation',
            'password'                      => 'nullable|required_with:password_lama,password_confirmation|min:4|confirmed',
            'password_confirmation'         => 'nullable|required_with:password,password_lama',
        ], [
            'username.required'             => 'Username wajib diisi!',
            'email.required'                => 'Email wajib diisi!',
            'email.email'                   => 'Format email tidak valid!',
            'email.unique'                  => 'Email sudah digunakan!',
            'role_id.required'              => 'Role wajib dipilih!',
            'role_id.exists'                => 'Role tidak valid!',
            'password_lama.required_with'   => 'Password lama wajib diisi!',
            'password.required_with'        => 'Password baru wajib diisi!',
            'password.min'                  => 'Password baru minimal 4 karakter!',
            'password.confirmed'            => 'Konfirmasi password baru tidak cocok!',
            'password_confirmation.required_with' => 'Konfirmasi password wajib diisi!',
        ]);

        try {
            $user = User::findOrFail($id);

            // Periksa password lama
            if ($request->filled('password')) {

                if (!Hash::check($request->password_lama, $user->password)) {
                    return redirect()->back()
                        ->withErrors([
                            'password_lama' => 'Password lama tidak sesuai!'
                        ])
                        ->withInput($request->except([
                            'password',
                            'password_lama',
                            'password_confirmation'
                        ]));
                }
            }
            $data = [
                'username'  => $request->username,
                'email'     => $request->email,
                'role_id'   => $request->role_id,
            ];

            // Simpan password baru jika diisi
            if ($request->filled('password')) {
                $data['password'] = Hash::make($request->password);
            }

            $user->update($data);

            return redirect()->route('user.index')
                ->with('success', 'Data User Berhasil Diupdate!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Data User Gagal Diupdate!')
                ->withInput($request->except([
                    'password',
                    'password_lama',
                    'password_confirmation'
                ]));
        }
    }

    public function destroy($id)
    {
        try {
            $user = User::findOrFail($id);

            if (auth()->id() == $user->id) {
                return redirect()->back()
                    ->with('error', 'Akun yang sedang digunakan tidak dapat dihapus!');
            }

            $user->delete();

            return redirect()->route('user.index')
                ->with('success', 'Data User Berhasil Dihapus!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Data User Gagal Dihapus!');
        }
    }
}
