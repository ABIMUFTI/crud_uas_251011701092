@extends('layouts.app')
@section('title', 'Beranda - AKTIVA')

@section('content')
{{-- Hero Section --}}
<div class="hero-box p-4 p-md-5 mb-5 shadow">
    <div class="row align-items-center g-4">
        <div class="col-lg-8">
            <span class="badge bg-warning text-dark mb-3 px-3 py-2 rounded-pill fw-bold">
                <i class="bi bi-stars me-1"></i> Portal Resmi Pengembangan Bakat & Minat
            </span>
            <h1 class="display-5 fw-bold mb-3">
                Wadah Kreativitas & Prestasi <span class="text-gold">Ekstrakurikuler</span>
            </h1>
            <p class="lead text-light opacity-75 mb-4">
                Temukan jadwal latihan rutin, profil pembina, serta informasi lengkap seluruh kegiatan ekstrakurikuler secara menyeluruh dalam satu platform terpadu.
            </p>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('public.daftar') }}" class="btn btn-gold px-4 py-2 rounded-pill">
                    <i class="bi bi-grid-fill me-1"></i> Lihat Semua Kegiatan
                </a>
                <a href="{{ route('public.profil') }}" class="btn btn-outline-light px-4 py-2 rounded-pill">
                    Tentang Kami
                </a>
            </div>
        </div>
        <div class="col-lg-4 d-none d-lg-block">
            <div class="bg-dark bg-opacity-50 border border-warning border-opacity-25 rounded-4 p-4 text-center">
                <i class="bi bi-trophy-fill text-gold" style="font-size: 4.5rem;"></i>
                <h5 class="fw-bold mt-2 mb-1">Aktif & Terstruktur</h5>
                <p class="small text-light opacity-75 mb-0">Jadwal terupdate langsung oleh tim pengelola.</p>
            </div>
        </div>
    </div>
</div>

{{-- Statistik Ringkas --}}
<div class="row g-3 mb-5">
    <div class="col-md-4">
        <div class="card-modern p-4 d-flex flex-row align-items-center gap-3 shadow-sm">
            <div class="rounded-3 bg-gold-soft p-3 fs-3"><i class="bi bi-calendar-check-fill"></i></div>
            <div>
                <h4 class="fw-bold mb-0">{{ $kegiatans->count() }}</h4>
                <small class="text-muted">Total Ekskul Terdaftar</small>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card-modern p-4 d-flex flex-row align-items-center gap-3 shadow-sm">
            <div class="rounded-3 bg-gold-soft p-3 fs-3"><i class="bi bi-people-fill"></i></div>
            <div>
                <h4 class="fw-bold mb-0">{{ $kegiatans->pluck('pembina')->unique()->count() }}</h4>
                <small class="text-muted">Pembina Aktif</small>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card-modern p-4 d-flex flex-row align-items-center gap-3 shadow-sm">
            <div class="rounded-3 bg-gold-soft p-3 fs-3"><i class="bi bi-clock-history"></i></div>
            <div>
                <h4 class="fw-bold mb-0">{{ $kegiatans->pluck('hari')->unique()->count() }} Hari</h4>
                <small class="text-muted">Jadwal Kegiatan Mingguan</small>
            </div>
        </div>
    </div>
</div>

{{-- Keunggulan Umum --}}
<div class="mb-5">
    <div class="text-center mb-4">
        <span class="badge bg-gold-soft px-3 py-1 rounded-pill fw-semibold">Informasi Terpadu</span>
        <h3 class="fw-bold mt-2">Mendukung Seluruh Minat & Bakat</h3>
    </div>
    <div class="row g-3">
        <div class="col-md-4">
            <div class="card-modern p-4 text-center h-100 shadow-sm">
                <i class="bi bi-calendar2-week-fill text-gold fs-1 mb-2"></i>
                <h6 class="fw-bold mb-1">Jadwal Teratur</h6>
                <small class="text-muted">Informasi hari dan jam pelaksanaan tercatat rapi untuk semua kegiatan.</small>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-modern p-4 text-center h-100 shadow-sm">
                <i class="bi bi-person-check-fill text-gold fs-1 mb-2"></i>
                <h6 class="fw-bold mb-1">Didampingi Pembina</h6>
                <small class="text-muted">Setiap unit kegiatan dibimbing langsung oleh pembina yang kompeten.</small>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-modern p-4 text-center h-100 shadow-sm">
                <i class="bi bi-globe2 text-gold fs-1 mb-2"></i>
                <h6 class="fw-bold mb-1">Terbuka & Mudah Diakses</h6>
                <small class="text-muted">Seluruh informasi kegiatan dapat dilihat kapan saja secara transparan.</small>
            </div>
        </div>
    </div>
</div>

{{-- Cuplikan 3 Kegiatan Terbaru --}}
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h3 class="fw-bold mb-0">Kegiatan Terbaru</h3>
        <small class="text-muted">Cuplikan jadwal kegiatan yang baru ditambahkan</small>
    </div>
    <a href="{{ route('public.daftar') }}" class="btn btn-outline-dark btn-sm rounded-pill px-3">
        Lihat Semua →
    </a>
</div>

<div class="row g-4">
    @forelse($kegiatans->take(3) as $item)
    <div class="col-md-4">
        <div class="card-modern h-100 d-flex flex-column shadow-sm">
            <img src="{{ str_starts_with($item->gambar ?? '', 'data:') ? $item->gambar : asset('storage/' . $item->gambar) }}" style="height: 200px; object-fit: cover;" class="w-100" alt="{{ $item->nama_kegiatan }}">
            <div class="p-4 d-flex flex-column flex-grow-1">
                <div class="mb-2 d-flex flex-wrap gap-1">
                    <span class="badge badge-jadwal rounded-pill px-2 py-1"><i class="bi bi-calendar3 me-1"></i>{{ $item->hari }}</span>
                    <span class="badge bg-light text-dark border rounded-pill px-2 py-1"><i class="bi bi-clock me-1"></i>{{ $item->waktu }}</span>
                </div>
                <h5 class="fw-bold mt-1">{{ $item->nama_kegiatan }}</h5>
                <p class="text-muted small mb-3"><i class="bi bi-person-badge me-1"></i>Pembina: {{ $item->pembina }}</p>
                <a href="{{ route('public.show', $item->id_kegiatan) }}" class="btn btn-dark btn-sm mt-auto rounded-pill">
                    View Detail →
                </a>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="alert alert-light border text-center py-4">
            Belum ada data kegiatan. Login sebagai admin untuk menambahkan data.
        </div>
    </div>
    @endforelse
</div>
@endsection