@extends('backend.v_layouts.app')

@section('content')

<div class="container-fluid">

    <h3 class="mb-4">{{ $judul }}</h3>

    <div class="card shadow-sm p-4">

        <form action="{{ route('backend.laporan.update', $laporan->id) }}" 
              method="POST" enctype="multipart/form-data">

            @csrf
            @method('PUT')

            {{-- TANGGAL --}}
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

            {{-- NAMA --}}
            <div class="mb-3">
                <label class="form-label">Nama</label>
                <input type="text" name="nama" class="form-control" 
                       value="{{ $laporan->nama }}">
            </div>

              {{-- HP --}}
            <div class="mb-3">
                <label class="form-label">Hp</label>
                <input type="text" name="hp" class="form-control"
                    value="{{ $laporan->hp }}">
            </div>

            {{-- LOKASI --}}
            <div class="mb-3">
                <label class="form-label">Lokasi</label>
                <input type="text" name="lokasi" class="form-control" 
                       value="{{ $laporan->lokasi }}">
            </div>

            {{-- JENIS KEKERASAN --}}
            <div class="mb-3">
                <label class="form-label">Jenis Kekerasan</label>
                <input type="text" name="jenis_kekerasan" class="form-control" 
                       value="{{ $laporan->jenis_kekerasan }}">
            </div>

            {{-- DESKRIPSI --}}
            <div class="mb-3">
                <label class="form-label">Deskripsi Singkat</label>
                <textarea name="deskripsi_singkat" class="form-control" rows="4">{{ $laporan->deskripsi_singkat }}</textarea>
            </div>

            {{-- BUKTI --}}
            <div class="mb-3">
                <label class="form-label">Bukti (gambar/video)</label> <br>

                @if ($laporan->upload_bukti)
                    @php 
                        $ext = strtolower(pathinfo($laporan->upload_bukti, PATHINFO_EXTENSION)); 
                    @endphp

                    {{-- Gambar --}}
                    @if (in_array($ext, ['jpg','jpeg','png','webp']))
                        <img src="{{ asset('storage/bukti/'.$laporan->upload_bukti) }}" 
                             width="150" class="mb-3 rounded">

                    {{-- Video --}}
                    @elseif (in_array($ext, ['mp4','webm']))
                        <video width="200" controls class="mb-3">
                            <source src="{{ asset('storage/bukti/'.$laporan->upload_bukti) }}">
                        </video>
                    @endif
                @endif

                <input type="file" name="upload_bukti" class="form-control mt-2">
            </div>

            {{-- STATUS --}}
            <div class="mb-3">
                <label class="form-label">Status Laporan</label>
                <select name="status_laporan" class="form-control">
                    <option value="baru" {{ $laporan->status_laporan=='baru' ? 'selected':'' }}>Baru</option>
                    <option value="diproses" {{ $laporan->status_laporan=='diproses' ? 'selected':'' }}>Diproses</option>
                    <option value="selesai" {{ $laporan->status_laporan=='selesai' ? 'selected':'' }}>Selesai</option>
                </select>
            </div>

            {{-- BUTTON --}}
            <button class="btn btn-primary">Simpan Perubahan</button>
            <a href="{{ route('backend.laporan.index') }}" class="btn btn-secondary">Kembali</a>

        </form>

    </div>

</div>

@endsection