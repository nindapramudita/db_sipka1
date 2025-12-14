@extends('backend.v_layouts.app')

@section('content')
<div class="container-fluid py-4">

    <h4 class="mb-3">{{ $judul }}</h4>

    <div class="card p-4 shadow">

        <form action="{{ route('backend.user.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <!--input nama, email, password-->

            <div class="mb-3">
                <label>Nama</label>
                <input type="text" name="nama" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Role</label>
                <select name="role" class="form-control" required>
                    <option value="0">Admin</option>
                    <option value="1">Pelapor</option>
                </select>
            </div>

            <button class="btn btn-success">Simpan</button>
            <a href="{{ route('backend.user.index') }}" class="btn btn-secondary">Kembali</a>

        </form>

    </div>

</div>
@endsection