<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Edukasi;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class EdukasiController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth'); // sesuaikan jika perlu
    }

    public function index()
    {
        $edukasi = Edukasi::latest()->paginate(10);
        return view('backend.v_edukasi.index', [
            'judul' => 'Edukasi',
            'edukasi' => $edukasi
        ]);
    }

    public function create()
    {
        return view('backend.v_edukasi.create', [
            'judul' => 'Tambah Edukasi'
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'kategori' => 'nullable|string|max:100',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'publish' => 'nullable|in:on'
        ]);

        $data = [
            'judul' => $validated['judul'],
            'isi' => $validated['isi'],
            'kategori' => $validated['kategori'] ?? null,
            'publish' => isset($validated['publish']) ? 1 : 0,
        ];

        if ($request->hasFile('thumbnail')) {
            $file = $request->file('thumbnail');
            $filename = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            // simpan ke storage/app/public/edukasi
            $file->storeAs('public/edukasi', $filename);
            $data['thumbnail'] = $filename;
        }

        Edukasi::create($data);

        return redirect()->route('backend.edukasi.index')->with('success', 'Artikel edukasi berhasil ditambah.');
    }

    public function show($id)
    {
        $item = Edukasi::findOrFail($id);
        return view('backend.v_edukasi.show', [
            'judul' => $item->judul,
            'item' => $item
        ]);
    }

    public function edit($id)
    {
        $item = Edukasi::findOrFail($id);
        return view('backend.v_edukasi.edit', [
            'judul' => 'Edit Edukasi',
            'item' => $item
        ]);
    }

    public function update(Request $request, $id)
    {
        $item = Edukasi::findOrFail($id);

        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'kategori' => 'nullable|string|max:100',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'publish' => 'nullable|in:on'
        ]);

        $item->judul = $validated['judul'];
        $item->isi = $validated['isi'];
        $item->kategori = $validated['kategori'] ?? null;
        $item->publish = isset($validated['publish']) ? 1 : 0;

        if ($request->hasFile('thumbnail')) {
            // hapus file lama jika ada
            if ($item->thumbnail && Storage::exists('public/edukasi/' . $item->thumbnail)) {
                Storage::delete('public/edukasi/' . $item->thumbnail);
            }

            $file = $request->file('thumbnail');
            $filename = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            $file->storeAs('public/edukasi', $filename);
            $item->thumbnail = $filename;
        }

        $item->save();

        return redirect()->route('backend.edukasi.index')->with('success', 'Artikel berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $item = Edukasi::findOrFail($id);

        // hapus thumbnail
        if ($item->thumbnail && Storage::exists('public/edukasi/' . $item->thumbnail)) {
            Storage::delete('public/edukasi/' . $item->thumbnail);
        }

        $item->delete();

        return redirect()->route('backend.edukasi.index')->with('success', 'Artikel berhasil dihapus.');
    }
}