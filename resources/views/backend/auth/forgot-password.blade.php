@extends('backend.v_login.login-layout')


@section('content')
<div class="container py-5">
    <h3>Lupa Password</h3>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('backend.password.send') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <button class="btn btn-primary">Kirim Instruksi Reset</button>
        <a href="{{ route('backend.login') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
