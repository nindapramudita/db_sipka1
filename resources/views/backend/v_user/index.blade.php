@extends('backend.v_layouts.app')

@section('content')
<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="text-dark">{{ $judul }}</h4>

        <a href="{{ route('backend.user.create') }}" class="btn btn-primary">
            + Tambah User
        </a>
    </div>

    <div class="card shadow border-radius-xl p-3">

        <table class="table align-items-center mb-0">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th width="180">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach($user as $u)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $u->nama }}</td>
                    <td>{{ $u->email }}</td>
                    <td>
                        @if($u->role == 0)
                            <span class="badge bg-primary">Admin</span>
                        @else
                            <span class="badge bg-success">Pelapor</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('backend.user.edit', $u->id) }}" class="btn btn-warning btn-sm">
                            Edit
                        </a>

                        <form action="{{ route('backend.user.destroy', $u->id) }}"
                              method="POST"
                              style="display: inline-block;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm"
                                    onclick="return confirm('Yakin hapus?')">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>

        </table>

    </div>

</div>
@endsection