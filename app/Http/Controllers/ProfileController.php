<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        return view('backend.v_profile.index', [
            'judul' => 'Profil Saya',
            'user'  => $user
        ]);
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'nama' => 'required|max:255',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);

        // Jika upload foto baru
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $namaFile = time() . '_' . $file->getClientOriginalName();

            // pastikan folder public/image ada
            if (!file_exists(public_path('image'))) {
                mkdir(public_path('image'), 0755, true);
            }

            // pindahkan file ke public/image (agar cocok dengan asset('image/...'))
            $file->move(public_path('image'), $namaFile);

            // hapus foto lama jika ada
            if ($user->foto && file_exists(public_path('image/' . $user->foto))) {
                @unlink(public_path('image/' . $user->foto));
            }

            $validated['foto'] = $namaFile;
        }

        $user->update($validated);

        return back()->with('success', 'Profil berhasil diperbarui!');
    }
}
