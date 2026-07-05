<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function edit()
    {
        return view('profile.edit');
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|max:100',
            'email' => 'required|email|max:100|unique:users,email,' . $user->id,
            'phone' => 'nullable|max:20',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only('name', 'email', 'phone');

        if ($request->hasFile('photo')) {
            if ($user->photo) {
                Storage::disk('public')->delete('user-photos/' . $user->photo);
            }
            $filename = $user->id . '_' . time() . '.' . $request->file('photo')->extension();
            $request->file('photo')->storeAs('user-photos', $filename, 'public');
            $data['photo'] = $filename;
        }

        $user->update($data);

        return back()->with('success', 'Profile berhasil diperbarui');
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:6|confirmed',
        ], [
            'password.confirmed' => 'Pastikan password yang dimasukkan sama dengan password baru.',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->with('failed', 'Password saat ini tidak valid. Periksa kembali dan coba lagi');
        }

        $user->update([
            'password' => $request->password,
        ]);

        return back()->with('success', 'Password berhasil diubah');
    }
}
