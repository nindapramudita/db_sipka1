@extends('backend.v_layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="card p-4 shadow" style="max-width:900px; margin:auto;">
        <h3>{{ $item->judul }}</h3>
        <div class="mb-2 text-muted">
            {{ $item->kategori ? $item->kategori . ' • ' : '' }} {{ $item->created_at->format('d M Y') }}
        </div>

        @if($item->thumbnail)
            <div class="mb-3">
                <img src="{{ asset('storage/edukasi/'.$item->thumbnail) }}" class="img-fluid rounded">
            </div>
        @endif

        <div class="article-content">
            {!! nl2br(e($item->isi)) !!}
        </div>

        <div class="mt-3">
            <a href="{{ route('backend.edukasi.index') }}" class="btn btn-secondary">Kembali</a>
            <a href="{{ route('backend.edukasi.edit', $item->id) }}" class="btn btn-edit">Edit</a>
        </div>
    </div>
</div>
@endsection