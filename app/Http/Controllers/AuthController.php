<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Method login
    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');
        $remember = $request->has('remember');

        if (Auth::attempt($credentials, $remember)) {
            $user = Auth::user();

            // Cek apakah user adalah admin berdasarkan email
            if ($user->email === 'admin@example.com') {
                return redirect()->route('admin.dashboard');
            } else {
                return redirect()->route('home')->with('success', 'Selamat datang, ' . $user->name . '!');
            }
        }

        return back()->with('error', 'Email atau password salah!');
    }

    // Method logout
    public function logout(Request $request)
{
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('home')->with('success', 'Berhasil logout.');
}

}
