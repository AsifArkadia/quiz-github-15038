<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    // Menampilkan halaman Profile
    public function index()
    {
        return view('profile.index');
    }

    // Memproses pergantian password
    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => [
                'required',
                'current_password',
            ],

            'password' => [
                'required',
                'string',
                'min:6',
                'confirmed',
                'different:current_password',
            ],
        ], [
            'current_password.required' =>
                'Password lama wajib diisi.',

            'current_password.current_password' =>
                'Password lama yang Anda masukkan tidak sesuai.',

            'password.required' =>
                'Password baru wajib diisi.',

            'password.min' =>
                'Password baru minimal 6 karakter.',

            'password.confirmed' =>
                'Konfirmasi password baru tidak cocok.',

            'password.different' =>
                'Password baru harus berbeda dari password lama.',
        ]);

        // Ambil pengguna yang sedang login
        $user = Auth::user();

        // Simpan password baru dalam bentuk hash
        $user->password = Hash::make($validated['password']);
        $user->save();

        return redirect()
            ->route('profile.index')
            ->with('success', 'Password berhasil diperbarui.');
    }
}
