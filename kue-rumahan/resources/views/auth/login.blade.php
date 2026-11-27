@extends('layouts.main')
@section('title', 'Login')
@section('content')
<div class="auth-card">
    <h3 class="text-center mb-4">Login</h3>
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus>
        </div>
        <div class="mb-4">
            <label class="form-label">Kata sandi</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button class="btn btn-warning w-100 py-2">Masuk</button>
    </form>
    <p class="text-center mt-4 mb-1 small">Belum punya akun?<br>
        <a href="{{ route('register') }}" class="fw-bold text-decoration-none" style="color:var(--pink)">Daftar di sini</a></p>
</div>
@endsection