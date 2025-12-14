<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Laporan;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class LaporanController extends Controller
{
    /**
     * Display a listing of the resource.
    */
    
public function index()
{
    $laporan = Laporan::orderBy('created_at', 'desc')->paginate(10);

    return view('backend.v_laporan.index', [
        'judul' => 'Data Laporan Kekerasan Anak',
        'laporan' => $laporan
    ]);
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.v_laporan.create', [
            'judul' => 'Tambah Laporan'
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());

        // Simpan file bukti jika ada
        if ($request->hasFile('upload_bukti')) {
            $file = $request->file('upload_bukti');
            $filename = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            $file->storeAs('public/bukti', $filename);
            $validated['upload_bukti'] = $filename;
        }

        // set default status
        if (!isset($validated['status_laporan']) || empty($validated['status_laporan'])) {
            $validated['status_laporan'] = 'baru';
        }

        Laporan::create($validated);

        return redirect()->route('backend.laporan.index')->with('success', 'Laporan berhasil ditambahkan!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $laporan = Laporan::findOrFail($id);

        return view('backend.v_laporan.edit', [
            'judul'   => 'Ubah Laporan',
            'laporan' => $laporan
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate($this->rules());

        $laporan = Laporan::findOrFail($id);

        // jika upload bukti baru -> simpan dan ganti nama
        if ($request->hasFile('upload_bukti')) {
            // hapus file lama jika ada
            if (!empty($laporan->upload_bukti) && Storage::disk('public')->exists('bukti/' . $laporan->upload_bukti)) {
                Storage::disk('public')->delete('bukti/' . $laporan->upload_bukti);
            }

            $file = $request->file('upload_bukti');
            $filename = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            $file->storeAs('public/bukti', $filename);
            $validated['upload_bukti'] = $filename;
        }

        $laporan->update($validated);

        return redirect()->route('backend.laporan.index')
                         ->with('success', 'Laporan berhasil diperbarui!');
    }

    /**
     * Quick status setter — ubah status (contoh: baru -> selesai)
     * Usage: PATCH /backend/laporan/{id}/status  dengan body { status: 'selesai' }
     */
    public function setStatus(Request $request, string $id)
    {
        $request->validate([
            'status' => 'required|in:baru,diproses,selesai',
        ]);

        $laporan = Laporan::findOrFail($id);
        $laporan->status_laporan = $request->input('status');
        $laporan->save();

        return redirect()->back()->with('success', 'Status laporan diubah menjadi: ' . $laporan->status_laporan);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $laporan = Laporan::findOrFail($id);

        // hapus file bukti jika ada
        if (!empty($laporan->upload_bukti) && Storage::disk('public')->exists('bukti/' . $laporan->upload_bukti)) {
            Storage::disk('public')->delete('bukti/' . $laporan->upload_bukti);
        }

        $laporan->delete();

        return redirect()->route('backend.laporan.index')->with('success', 'Data berhasil dihapus!');
    }

    /**
     * Validation rules (digunakan oleh store & update)
     */
    private function rules(): array
    {
        return [
            'tanggal'          => 'nullable|date', // Tambahkan aturan ini
            'nama'             => 'required|max:255',
            'hp'               => 'nullable|max:20',
            'lokasi'           => 'required|max:255',
            'jenis_kekerasan'  => 'required|max:100',
            // kamu sebelumnya ubah jadi min:1 — saya pertahankan
            'deskripsi_singkat'=> 'required|min:1',
            'upload_bukti'     => 'nullable|mimes:jpg,jpeg,png,gif,webp,mp4,webm,ogg|max:20480',
            'status_laporan'   => 'nullable|in:baru,diproses,selesai',
        ];
    }
}