@extends('layouts.app')
@section('title', 'Detail Kegiatan Ekstrakurikuler')

@section('content')
<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="row g-0">
        <div class="col-md-5">
            <img src="{{ str_starts_with($kegiatan->gambar ?? '', 'data:') ? $kegiatan->gambar : asset('storage/' . $kegiatan->gambar) }}" class="img-fluid h-100 w-100" style="object-fit: cover; min-height: 280px;" alt="{{ $kegiatan->nama_kegiatan }}">
        </div>
        <div class="col-md-7">
            <div class="card-body p-4">
                <div class="mb-2">
                    <span class="badge badge-jadwal rounded-pill px-3 py-1">📅 {{ $kegiatan->hari }}</span>
                    <span class="badge bg-light text-dark border rounded-pill px-3 py-1">⏰ {{ $kegiatan->waktu }}</span>
                </div>
                <h2 class="fw-bold mt-2">{{ $kegiatan->nama_kegiatan }}</h2>
                <hr>
                <p class="mb-2"><strong>ID Kegiatan:</strong> #{{ $kegiatan->id_kegiatan }}</p>
                <p class="mb-3"><strong>Pembina:</strong> {{ $kegiatan->pembina }}</p>
                <p class="text-secondary"><strong>Deskripsi:</strong><br>{{ $kegiatan->deskripsi ?? 'Tidak ada deskripsi tambahan.' }}</p>
                <a href="{{ url()->previous() }}" class="btn btn-dark btn-sm px-4 mt-3 rounded-pill">← Kembali</a>
            </div>
        </div>
    </div>
</div>
@endsection