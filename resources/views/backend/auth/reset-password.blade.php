@extends('backend.v_login.login-layout')

@section('content')
<div class="container py-5" style="max-width: 500px">
    <h3 class="mb-3">Reset Password</h3>

    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $err)
                <div>{{ $err }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('backend.password.reset.save') }}" method="POST">
        @csrf

        <input type="hidden" name="email" value="{{ $email }}">

        <div class="mb-3">
            <label>Password Baru</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Konfirmasi Password</label>
            <input type="password" name="password_confirmation" class="form-control" required>
        </div>

        <button class="btn btn-success w-100">
            Simpan Password
        </button>
    </form>
</div>
@endsection
