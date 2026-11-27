@extends('layouts.main')
@section('title', 'Daftar Akun')
@section('content')
<div class="auth-card">
    <h3 class="text-center mb-4">Daftar Akun</h3>
    <form method="POST" action="{{ route('register') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label">Nama</label>
            <input type="text" name="name" value="{{ old('name') }}" class="form-control" required autofocus>
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Kata sandi</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <div class="mb-4">
            <label class="form-label">Ulangi kata sandi</label>
            <input type="password" name="password_confirmation" class="form-control" required>
        </div>
        <button class="btn btn-warning w-100 py-2">Daftar</button>
    </form>
    <p class="text-center mt-4 mb-0 small">Sudah punya akun?
        <a href="{{ route('login') }}" class="fw-bold text-decoration-none" style="color:var(--pink)">Login</a></p>
</div>
@endsection