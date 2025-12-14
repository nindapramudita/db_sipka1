@extends('backend.v_layouts.app')

@section('content')
<div class="container-fluid py-4">
    <h4 class="mb-3">{{ $judul }}</h4>

    <div class="card p-4 shadow" style="max-width:900px; margin:auto;">
        <form action="{{ route('backend.edukasi.update', $item->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Judul</label>
                <input type="text" name="judul" class="form-control" value="{{ old('judul', $item->judul) }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Kategori (opsional)</label>
                <input type="text" name="kategori" class="form-control" value="{{ old('kategori', $item->kategori) }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Thumbnail saat ini</label>
                <div>
                    @if($item->thumbnail)
                        <img src="{{ asset('storage/edukasi/'.$item->thumbnail) }}" width="120" class="rounded mb-2">
                    @else
                        <div class="text-muted small">Tidak ada thumbnail</div>
                    @endif
                </div>
                <label class="form-label mt-2">Ganti Thumbnail (opsional)</label>
                <input type="file" name="thumbnail" class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label">Isi</label>
                <textarea name="isi" rows="8" class="form-control" required>{{ old('isi', $item->isi) }}</textarea>
            </div>

            <div class="mb-3 form-check">
                <input type="checkbox" name="publish" id="publish" class="form-check-input" {{ $item->publish ? 'checked' : '' }}>
                <label for="publish" class="form-check-label">Publish</label>
            </div>

            <button class="btn btn-primary">Simpan Perubahan</button>
            <a href="{{ route('backend.edukasi.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection