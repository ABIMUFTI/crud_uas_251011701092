@extends('layouts.app')
@section('title', 'Profil & Kontak - AKTIVA')

@section('content')
<div class="hero-box p-4 p-md-5 mb-4 shadow">
    <span class="badge bg-warning text-dark mb-2 px-3 py-1 rounded-pill fw-bold">Profil Portal</span>
    <h1 class="fw-bold mb-3">Tentang <span class="text-gold">AKTIVA</span></h1>
    <p class="text-light opacity-75 mb-3 col-lg-10">
        <strong>AKTIVA</strong> (<em>Aplikasi Kegiatan Terpadu & Informasi Ekstrakurikuler</em>) adalah portal web modern yang dirancang sebagai pusat informasi resmi untuk mendata, mempublikasikan jadwal, dan mendokumentasikan seluruh kegiatan ekstrakurikuler secara terpusat.
    </p>
    <p class="text-light opacity-75 mb-4 col-lg-10 small">
        Melalui platform ini, calon anggota maupun peserta aktif dapat memantau jadwal latihan rutin, mengenal pembina di tiap bidang, serta mengirimkan pertanyaan langsung kepada pengelola. Di sisi lain, admin memiliki ruang kendali khusus untuk memperbarui data secara real-time dan mencetak laporan rekapitulasi PDF kapan saja dibutuhkan.
    </p>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-7">
        <div class="card-modern p-4 h-100 shadow-sm">
            <span class="badge bg-gold-soft px-3 py-1 rounded-pill fw-semibold mb-2">LATAR BELAKANG</span>
            <h4 class="fw-bold mb-3">Transparansi Informasi & Kemudahan Pengelolaan Data</h4>
            <p class="text-secondary small mb-3">
                Dikembangkan oleh <strong class="text-white">Abi Mufti Narvani Iztihadi (NIM: 251011701092)</strong> sebagai proyek UAS mata kuliah <strong class="text-white">Rekayasa Web — Program Studi Sistem Informasi S-1 Universitas Pamulang</strong>.
            </p>
            <ul class="list-unstyled small text-secondary mb-0">
                <li class="mb-2"><i class="bi bi-check-circle-fill text-gold me-2"></i>Akses informasi jadwal ekstrakurikuler secara langsung tanpa perlu login.</li>
                <li class="mb-2"><i class="bi bi-check-circle-fill text-gold me-2"></i>Manajemen data terpusat (CRUD lengkap) dengan validasi ketat khusus untuk admin.</li>
                <li><i class="bi bi-check-circle-fill text-gold me-2"></i>Cetak laporan rekapitulasi kegiatan dalam format PDF siap arsip.</li>
            </ul>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card-modern p-4 h-100 shadow-sm">
            <h4 class="fw-bold mb-3"><i class="bi bi-building text-gold me-2"></i>Informasi Sekretariat</h4>
            <ul class="list-unstyled small text-secondary mb-4">
                <li class="mb-2"><i class="bi bi-trophy-fill text-gold me-2"></i><strong>Total Ekskul Aktif:</strong> {{ $totalKegiatan }} Kegiatan</li>
                <li class="mb-2"><i class="bi bi-clock-fill text-gold me-2"></i><strong>Jam Layanan:</strong> Senin - Sabtu (08:00 - 17:00 WIB)</li>
                <li class="mb-2"><i class="bi bi-envelope-fill text-gold me-2"></i><strong>Email:</strong> info@aktiva-ekskul.id</li>
                <li><i class="bi bi-geo-alt-fill text-gold me-2"></i><strong>Lokasi:</strong> Gedung Student Center Lt. 1</li>
            </ul>
            <a href="{{ route('public.daftar') }}" class="btn btn-gold w-100 rounded-pill">
                Lihat Daftar Kegiatan →
            </a>
        </div>
    </div>
</div>

{{-- Form Kirim Pesan Cepat --}}
<div class="card-modern p-4 shadow-sm">
    <h4 class="fw-bold mb-1"><i class="bi bi-send-fill text-gold me-2"></i>Kirim Pesan Cepat</h4>
    <p class="text-secondary small mb-3">Ada pertanyaan seputar jadwal atau ingin mendaftar kegiatan? Kirim pesan ke admin.</p>

    @if(session('success_pesan'))
        <div class="alert alert-success py-2 small">{{ session('success_pesan') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger py-2 small">
            <ul class="mb-0">@foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach</ul>
        </div>
    @endif

    <form action="{{ route('public.pesan') }}" method="POST">
        @csrf
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Nama Lengkap</label>
                <input type="text" name="nama" class="form-control" placeholder="Masukkan nama Anda" required>
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">NO WA / Email</label>
                <input type="text" name="kontak" class="form-control" placeholder="Contoh: 083123456789" required>
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Ekskul yang Diminati</label>
                <select name="kegiatan_diminati" class="form-select">
                    <option value="">-- Pilih Kegiatan (Opsional) --</option>
                    @foreach($kegiatans as $k)
                        <option value="{{ $k->nama_kegiatan }}">{{ $k->nama_kegiatan }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12">
                <label class="form-label small fw-semibold">Pesan / Pertanyaan</label>
                <textarea name="pesan" class="form-control" rows="3" placeholder="Tuliskan pertanyaan Anda di sini..." required></textarea>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-gold px-4 rounded-pill">
                    <i class="bi bi-send me-1"></i> Kirim Pesan
                </button>
            </div>
        </div>
    </form>
</div>
@endsection