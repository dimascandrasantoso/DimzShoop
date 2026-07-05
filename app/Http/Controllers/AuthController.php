<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    // LOGIN
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email|max:100',
            'password' => 'required|max:75',
        ]);

        if (Auth::attempt($request->only('email', 'password'))) {
            $request->session()->regenerate();
            if (Auth::user()->role === 'admin') {
                return redirect('/admin/dashboard');
            }
            return redirect('/');
        }

        return back()->with('failed', 'Email atau password salah');
    }

    // REGISTER
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed'
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password
        ]);

        return redirect('/login')->with('success', 'Register berhasil');
    }

    // LOGOUT
    public function logout()
    {
        Auth::logout();

        return redirect('/login');
    }

    //ubahpassword
    public function forgotPassword(Request $request)
{
    $request->validate([
        'email' => 'required|email',
        'current_password' => 'required',
        'password' => 'required|min:6|confirmed'
    ], [
        'password.confirmed' => 'Pastikan password yang dimasukkan sama dengan password baru.',
    ]);

    $user = User::where('email', $request->email)->first();

    if (!$user) {
        return back()->with('failed', 'Email tidak ditemukan');
    }

    if (!Hash::check($request->current_password, $user->password)) {
        return back()->with('failed', 'Password saat ini tidak valid. Periksa kembali dan coba lagi');
    }

    $user->update([
        'password' => $request->password
    ]);

    return redirect('/login')->with('success', 'Password berhasil direset');
}
}