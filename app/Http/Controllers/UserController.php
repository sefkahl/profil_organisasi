<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $user = User::all();
        return view('admin.user.index', compact('user'));
    }

    public function create()
    {
        return view('admin.user.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:4|confirmed',
            'role' => 'required|in:admin,petugas',
        ], [
            'username.required' => 'Username wajib diisi!',
            'email.required' => 'Email wajib diisi!',
            'email.email' => 'Format email tidak valid!',
            'email.unique' => 'Email sudah digunakan!',
            'password.required' => 'Password wajib diisi!',
            'password.min' => 'Password minimal 4 karakter!',
            'password.confirmed' => 'Konfirmasi password tidak cocok!',
            'role.required' => 'Role wajib dipilih!',
            'role.in' => 'Role tidak valid!',
        ]);

        try {
            User::create([
                'username' => $request->username,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => $request->role,
            ]);

            return redirect()->route('user.index')
                ->with('success', 'User Berhasil Ditambahkan');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'User Gagal Ditambahkan!')
                ->withInput();
        }
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.user.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'username' => 'required',
            'email' => 'required|email|unique:users,email,' . $id,
            'role' => 'required|in:admin,petugas',
            'password_lama' => 'nullable',
            'password_confirmation' => 'nullable',
        ], [
            'username.required' => 'Username wajib diisi!',
            'email.required' => 'Email wajib diisi!',
            'email.email' => 'Format email tidak valid!',
            'email.unique' => 'Email sudah digunakan!',
            'role.required' => 'Role wajib dipilih!',
            'role.in' => 'Role tidak valid!',
        ]);

        try {
            $user = User::findOrFail($id);

            // Pemeriksaan password jika salah satu kolom diisi
            if ($request->filled('password_lama') || $request->filled('password_confirmation')) {

                if (!$request->filled('password_lama') || !$request->filled('password_confirmation')) {
                    return redirect()->back()
                        ->with('error', 'Isi kedua kolom password!')
                        ->withInput();
                }

                if (!Hash::check($request->password_lama, $user->password)) {
                    return redirect()->back()
                        ->with('error', 'Password lama tidak sesuai!')
                        ->withInput();
                }

                if (!Hash::check($request->password_confirmation, $user->password)) {
                    return redirect()->back()
                        ->with('error', 'Konfirmasi password tidak sesuai!')
                        ->withInput();
                }
            }

            $user->update([
                'username' => $request->username,
                'email' => $request->email,
                'role' => $request->role,
            ]);

            return redirect()->route('user.index')
                ->with('success', 'Data User Berhasil Diupdate!');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Data User Gagal Diupdate!')
                ->withInput();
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
                ->with('success', 'Data User Berhasil Dihapus');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Data User Gagal Dihapus!');
        }
    }
}
