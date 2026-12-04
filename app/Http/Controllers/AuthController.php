<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthController extends Controller
{
    function index()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ], [
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Format email tidak valid',
            'password.required' => 'Password wajib diisi',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return redirect()->back()
                ->with('error', 'Email tidak ditemukan!')
                ->withInput($request->only('email'));
        }

        $infoLogin = [
            'email' => $request->email,
            'password' => $request->password,
        ];

        if (Auth::attempt($infoLogin)) {
            $request->session()->regenerate();

            return redirect()->route('dashboard');
        } else {
            return redirect()->back()
                ->with('error', 'Password yang Anda masukkan salah!')
                ->withInput($request->only('email'));
        }
    }
    public function logout(){
        Auth::logout(Auth::user());
        return redirect('/login');
    }
}
