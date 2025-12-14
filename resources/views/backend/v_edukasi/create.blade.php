@extends('backend.v_layouts.app')

@section('content')
<div class="container-fluid py-4">
    <h4 class="mb-3">{{ $judul }}</h4>

    <div class="card p-4 shadow" style="max-width:900px; margin:auto;">
        <form action="{{ route('backend.edukasi.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label class="form-label">Judul</label>
                <input type="text" name="judul" class="form-control" value="{{ old('judul') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Kategori (opsional)</label>
                <input type="text" name="kategori" class="form-control" value="{{ old('kategori') }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Thumbnail (jpg/png/webp)</label>
                <input type="file" name="thumbnail" class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label">Isi</label>
                <textarea name="isi" rows="8" class="form-control" required>{{ old('isi') }}</textarea>
            </div>

            <div class="mb-3 form-check">
                <input type="checkbox" name="publish" id="publish" class="form-check-input" checked>
                <label for="publish" class="form-check-label">Publish</label>
            </div>

            

            <button class="btn btn-primary">Simpan</button>
            <a href="{{ route('backend.edukasi.index') }}" class="btn btn-secondary">Batal </a>
        </form>
    </div>
</div>
@endsection