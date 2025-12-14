@extends('backend.v_layouts.app')

@section('content')
<div class="container-fluid py-4">

    <h4 class="mb-3">{{ $judul }}</h4>

    <div class="card p-4 shadow">

        <form action="{{ route('backend.user.update', $user->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Nama</label>
                <input type="text" name="nama" class="form-control" value="{{ $user->nama }}" required>
            </div>

            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" value="{{ $user->email }}" required>
            </div>

            <div class="mb-3">
                <label>Role</label>
                <select name="role" class="form-control">
                    <option value="0" @if($user->role==0) selected @endif>Admin</option>
                    <option value="1" @if($user->role==1) selected @endif>Pelapor</option>
                </select>
            </div>

            <button class="btn btn-primary">Update</button>
            <a href="{{ route('backend.user.index') }}" class="btn btn-secondary">Kembali</a>

        </form>

    </div>

</div>
@endsection