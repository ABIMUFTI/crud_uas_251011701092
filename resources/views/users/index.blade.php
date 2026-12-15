@extends('layouts.app')
@section('title', 'Kelola User Admin - AKTIVA')

@section('content')
<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-2 p-4">
        <div>
            <h3 class="fw-bold mb-1">Kelola User Admin</h3>
            <p class="text-muted small mb-0">Tambah atau kelola akun pengelola yang memiliki akses login ke dashboard.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('kegiatan.index') }}" class="btn btn-outline-light btn-sm px-3 py-2">← Dashboard</a>
            <a href="{{ route('users.create') }}" class="btn btn-gold btn-sm px-3 py-2">+ Tambah User Baru</a>
        </div>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success small">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert alert-danger small">{{ session('error') }}</div>
@endif

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Lengkap</th>
                        <th>Username</th>
                        <th>Dibuat Pada</th>
                        <th width="160">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $i => $u)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>
                            <span class="fw-semibold">{{ $u->name }}</span>
                            @if(auth()->id() == $u->id)
                                <span class="badge bg-success ms-1">Sedang Login</span>
                            @endif
                        </td>
                        <td><span class="text-gold fw-semibold">{{ $u->username }}</span></td>
                        <td class="small text-muted">{{ $u->created_at->format('d M Y, H:i') }}</td>
                        <td>
                            <a href="{{ route('users.edit', $u->id) }}" class="btn btn-outline-warning btn-sm">Edit</a>
                            @if(auth()->id() != $u->id)
                            <form action="{{ route('users.destroy', $u->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus user ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-outline-danger btn-sm">Hapus</button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection