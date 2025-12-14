@extends('backend.v_layouts.app')

@section('content')

<div class="container-fluid py-4">

    <h4 class="mb-3">{{ $judul }}</h4>

        {{-- FORM TAMBAH LAPORAN --}}
        <div class="card p-4 shadow-sm">
    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Ada error saat input:</strong>
            <ul class="mb-0">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

        <form action="{{ route('backend.laporan.store') }}"
              method="POST" enctype="multipart/form-data">

            @csrf

            <div class="mb-3">
                <label>Tanggal</label>
                <input type="text" name="nama" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Nama</label>
                <input type="text" name="nama" class="form-control" required>
            </div>
            
        <div class="row">
        <div class="col-md-6 mb-3">
            <label for="hp" class="form-label">Nomor HP Pelapor (Opsional)</label>
            <input type="text" 
                name="hp" 
                id="hp" 
                class="form-control" 
                value="{{ old('hp') }}" 
                placeholder="Masukkan Nomor HP Pelapor">
            @error('hp')
                <div class="text-danger small">{{ $message }}</div>
            @enderror
        </div>

            <div class="mb-3">
                <label>Lokasi</label>
                <input type="text" name="lokasi" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Jenis Kekerasan</label>
                <input type="text" name="jenis_kekerasan" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Deskripsi Singkat</label>
                <textarea name="deskripsi_singkat" class="form-control" rows="4" required></textarea>
            </div>

            <div class="mb-3">
                <label>Upload Bukti</label>
                <input type="file" name="upload_bukti" class="form-control">
            </div>

            <button class="btn btn-primary">Simpan</button>
            <a href="{{ route('backend.laporan.index') }}" class="btn btn-secondary">Kembali</a>

        </form>

    </div>

</div>

@endsection
