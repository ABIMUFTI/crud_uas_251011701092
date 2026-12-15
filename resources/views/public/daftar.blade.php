@extends('layouts.app')
@section('title', 'Daftar Kegiatan - AKTIVA')

@section('content')
<div class="card-modern p-4 mb-4 shadow-sm">
    <div class="row align-items-center g-3">
        <div class="col-md-7">
            <h2 class="fw-bold mb-1">Daftar Seluruh Kegiatan Ekstrakurikuler</h2>
            <p class="text-muted mb-0 small">Cari nama kegiatan, hari latihan, atau nama pembina dengan cepat.</p>
        </div>
        <div class="col-md-5">
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                <input type="text" id="cariEkskul" class="form-control border-start-0" placeholder="Cari ekskul atau hari...">
            </div>
        </div>
    </div>
</div>

<div class="row g-4" id="listEkskul">
    @forelse($kegiatans as $item)
    <div class="col-md-6 col-lg-4 item-ekskul">
        <div class="card-modern h-100 d-flex flex-column shadow-sm">
            <img src="{{ str_starts_with($item->gambar ?? '', 'data:') ? $item->gambar : asset('storage/' . $item->gambar) }}" style="height: 210px; object-fit: cover;" class="w-100" alt="{{ $item->nama_kegiatan }}">
            <div class="p-4 d-flex flex-column flex-grow-1">
                <div class="mb-2 d-flex flex-wrap gap-1">
                    <span class="badge badge-jadwal rounded-pill px-2 py-1"><i class="bi bi-calendar3 me-1"></i>{{ $item->hari }}</span>
                    <span class="badge bg-light text-dark border rounded-pill px-2 py-1"><i class="bi bi-clock me-1"></i>{{ $item->waktu }}</span>
                </div>
                <h5 class="fw-bold mt-1 mb-2">{{ $item->nama_kegiatan }}</h5>
                <p class="text-muted small mb-2"><strong>Pembina:</strong> {{ $item->pembina }}</p>
                <p class="text-secondary small mb-4">
                    {{ \Illuminate\Support\Str::limit($item->deskripsi ?? 'Kegiatan pembinaan bakat dan minat ekstrakurikuler.', 95) }}
                </p>
                <a href="{{ route('public.show', $item->id_kegiatan) }}" class="btn btn-gold btn-sm mt-auto rounded-pill">
                    View Detail →
                </a>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="alert alert-light border text-center py-5">
            Belum ada kegiatan ekstrakurikuler yang ditambahkan.
        </div>
    </div>
    @endforelse
</div>
@endsection

@push('scripts')
<script>
    $('#cariEkskul').on('keyup', function() {
        let kata = $(this).val().toLowerCase();
        $('.item-ekskul').filter(function() {
            $(this).toggle($(this).text().toLowerCase().indexOf(kata) > -1);
        });
    });
</script>
@endpush