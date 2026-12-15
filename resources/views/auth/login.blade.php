@extends('layouts.app')
@section('title', 'Login Admin - Ekskul Basket')

@section('content')
<div class="row justify-content-center align-items-center" style="min-height: 65vh;">
    <div class="col-md-5 col-lg-4">
        <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="p-4 text-center text-white" style="background: #0f172a; border-bottom: 3px solid #f97316;">
                <h4 class="fw-bold mb-0">Login Pengelola</h4>
                <small class="text-secondary">Masuk untuk mengelola data kegiatan</small>
            </div>
            <div class="card-body p-4 bg-white">
                @if($errors->any())
                    <div class="alert alert-danger py-2 small">{{ $errors->first() }}</div>
                @endif
                <form action="{{ route('login.post') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Username</label>
                        <input type="text" name="username" class="form-control" value="{{ old('username') }}" placeholder="Masukkan username" required autofocus>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold small">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                    </div>
                    <button type="submit" class="btn btn-orange w-100 py-2 rounded-3">Masuk ke Dashboard</button>
                </form>
                <div class="text-center mt-3">
                    <a href="{{ route('home') }}" class="text-decoration-none small text-muted">← Kembali ke Beranda</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection