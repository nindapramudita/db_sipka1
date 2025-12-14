@extends('backend.v_layouts.app')

@section('content')

<div class="container-fluid py-4">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">{{ $judul }}</h4>

        <a href="{{ route('backend.edukasi.create') }}" class="btn btn-warning text-white">
            + Buat Artikel
        </a>
    </div>

    {{-- GRID ARTIKEL --}}
    <div class="row g-4">

        @forelse($edukasi as $item)
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0 rounded-4">

                    {{-- THUMBNAIL --}}
                    @if($item->thumbnail)
                        <img
                            src="{{ asset('storage/edukasi/'.$item->thumbnail) }}"
                            class="card-img-top rounded-top-4"
                            style="height:220px; object-fit:cover;"
                            alt="{{ $item->judul }}"
                        >
                    @else
                        <div class="d-flex align-items-center justify-content-center bg-light rounded-top-4"
                             style="height:220px;">
                            <span class="text-muted">Tidak ada gambar</span>
                        </div>
                    @endif

                    {{-- BODY --}}
                    <div class="card-body d-flex flex-column">

                        {{-- TANGGAL --}}
                        <small class="text-muted mb-1">
                            {{ \Carbon\Carbon::parse($item->created_at)->translatedFormat('l, d F Y') }}
                        </small>

                        {{-- JUDUL --}}
                        <h6 class="fw-bold mb-3">
                            {{ \Illuminate\Support\Str::limit($item->judul, 50) }}
                        </h6>

                        {{-- BUTTON --}}
                        <a href="{{ route('backend.edukasi.show', $item->id) }}"
                           class="btn btn-warning text-white mt-auto rounded-pill">
                            Baca Selengkapnya
                        </a>

                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-secondary text-center">
                    Belum ada artikel edukasi.
                </div>
            </div>
        @endforelse

    </div>

    {{-- PAGINATION --}}
    <div class="mt-4 d-flex justify-content-center">
        {{ $edukasi->links() }}
    </div>

</div>

@endsection