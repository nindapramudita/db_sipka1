<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // tampilkan form lupa password
    public function forgotPasswordForm()
    {
        return view('backend.auth.forgot-password');
    }

    // terima email user -> jika ada redirect ke form reset
    public function forgotPasswordCheck(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return redirect()->back()->with('error', 'Email tidak terdaftar.');
        }

        // metode sederhana: buka halaman reset langsung dengan email (untuk tugas kuliah)
        // NOTE: di produksi sebaiknya gunakan token & email
        return redirect()->route('backend.password.reset.form', ['email' => $user->email]);

    }

    // tampilkan form reset (dengan email)
    public function resetPasswordForm($email)
    {
        return view('backend.auth.reset-password', ['email' => $email]);
    }

    // simpan password baru
    public function resetPasswordSave(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:5|confirmed',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return redirect()->route('backend.login')->with('error', 'User tidak ditemukan.');
        }

        $user->password = Hash::make($request->password);
        $user->save();

        return redirect()->route('backend.login')->with('success', 'Password berhasil diubah. Silakan login.');
    }
}
