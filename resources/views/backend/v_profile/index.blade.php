@extends('backend.v_layouts.app')

@section('content')

<div class="container-fluid">

    <h3 class="mb-4">{{ $judul }}</h3>

    <div class="card shadow p-4" style="max-width: 600px; margin: auto;">

        {{-- ALERT --}}
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        {{-- FOTO --}}
        <div class="text-center mb-4">
            <img src="{{ asset('image/' . ($user->foto ?? 'pibi.png')) }}"
                 class="rounded-circle shadow"
                 width="120"
                 height="120"
                 style="object-fit: cover;">
        </div>

        <form action="{{ route('backend.profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf

            {{-- NAMA --}}
            <div class="mb-3">
                <label class="form-label">Nama</label>
                <input type="text" name="nama" class="form-control" value="{{ $user->nama }}">
            </div>

            {{-- EMAIL (readonly) --}}
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="text" class="form-control" value="{{ $user->email }}" readonly>
            </div>

            {{-- FOTO --}}
            <div class="mb-3">
                <label class="form-label">Ganti Foto</label>
                <input type="file" name="foto" class="form-control">
            </div>

            <button class="btn btn-primary w-100">Simpan Perubahan</button>

        </form>
    </div>

</div>

@endsection