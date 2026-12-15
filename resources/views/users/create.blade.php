@extends('layouts.app')
@section('title', 'Tambah User Admin')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-header text-white fw-bold py-3" style="background: #18181f; border-bottom: 2px solid #f59e0b;">
                Tambah User Admin Baru
            </div>
            <div class="card-body p-4">
                @if($errors->any())
                    <div class="alert alert-danger small">
                        <ul class="mb-0">@foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach</ul>
                    </div>
                @endif
                <form action="{{ route('users.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Username</label>
                        <input type="text" name="username" class="form-control" value="{{ old('username') }}" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Password (min. 6 karakter)</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('users.index') }}" class="btn btn-light border px-4">Kembali</a>
                        <button type="submit" class="btn btn-gold px-4">Simpan User</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection