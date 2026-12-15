@extends('layouts.app')
@section('title', 'Dashboard - Kelola Kegiatan')

@section('content')
<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-2 p-4">
        <div>
            <h3 class="fw-bold mb-1">Kelola Data Kegiatan Ekstrakurikuler</h3>
            <p class="text-muted small mb-0">AKTIVA • Total data: <strong>{{ $kegiatans->count() }}</strong> kegiatan</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('users.index') }}" class="btn btn-outline-warning btn-sm px-3 py-2 fw-semibold">👤 Kelola User</a>
            <a href="{{ route('kegiatan.pdf') }}" class="btn btn-danger btn-sm px-3 py-2 fw-semibold">📄 Export PDF</a>
            <a href="{{ route('kegiatan.create') }}" class="btn btn-gold btn-sm px-3 py-2">+ Tambah Kegiatan</a>
        </div>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card border-0 shadow-sm rounded-4 mb-5">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table id="tabelKegiatan" class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Gambar</th>
                        <th>Nama Kegiatan</th>
                        <th>Hari</th>
                        <th>Waktu</th>
                        <th>Pembina</th>
                        <th width="180">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($kegiatans as $item)
                    <tr>
                        <td class="fw-bold">#{{ $item->id_kegiatan }}</td>
                        <td>
                            <img src="{{ str_starts_with($item->gambar ?? '', 'data:') ? $item->gambar : asset('storage/' . $item->gambar) }}" width="75" height="55" style="object-fit: cover;" class="rounded shadow-sm">
                        </td>
                        <td class="fw-semibold">{{ $item->nama_kegiatan }}</td>
                        <td><span class="badge badge-jadwal rounded-pill">{{ $item->hari }}</span></td>
                        <td>{{ $item->waktu }}</td>
                        <td>{{ $item->pembina }}</td>
                        <td>
                            <a href="{{ route('kegiatan.show', $item->id_kegiatan) }}" class="btn btn-outline-info btn-sm">Detail</a>
                            <a href="{{ route('kegiatan.edit', $item->id_kegiatan) }}" class="btn btn-outline-warning btn-sm">Edit</a>
                            <form action="{{ route('kegiatan.destroy', $item->id_kegiatan) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus kegiatan ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-outline-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Pesan Masuk dari Pengunjung --}}
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
        <h5 class="fw-bold mb-3"><i class="bi bi-chat-left-text-fill text-gold me-2"></i>Pesan Masuk ({{ $pesans->count() }})</h5>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Pengirim</th>
                        <th>NIM / Email</th>
                        <th>Minat Ekskul</th>
                        <th>Pesan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pesans as $p)
                    <tr>
                        <td class="fw-semibold">{{ $p->nama }}</td>
                        <td>{{ $p->kontak }}</td>
                        <td><span class="badge badge-jadwal">{{ $p->kegiatan_diminati ?? 'Umum' }}</span></td>
                        <td>{{ $p->pesan }}</td>
                        <td>
                            <form action="{{ route('pesan.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Hapus pesan ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-outline-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-3">Belum ada pesan masuk.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('#tabelKegiatan').DataTable({
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                paginate: { previous: "Sebelumnya", next: "Berikutnya" }
            }
        });
    });
</script>
@endpush