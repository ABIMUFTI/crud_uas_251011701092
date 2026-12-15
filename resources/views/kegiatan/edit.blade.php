@extends('layouts.app')
@section('title', 'Edit Kegiatan Ekstrakurikuler')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-header text-white fw-bold py-3" style="background: #18181f; border-bottom: 2px solid #f59e0b;">
                Edit Kegiatan Ekstrakurikuler
            </div>
            <div class="card-body p-4">
                @if($errors->any())
                    <div class="alert alert-danger small">
                        <ul class="mb-0">@foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach</ul>
                    </div>
                @endif
                <form action="{{ route('kegiatan.update', $kegiatan->id_kegiatan) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Gambar Saat Ini</label><br>
                        <img src="{{ str_starts_with($kegiatan->gambar ?? '', 'data:') ? $kegiatan->gambar : asset('storage/' . $kegiatan->gambar) }}" width="160" class="rounded mb-2 shadow-sm">
                        <input type="file" name="gambar" class="form-control" accept="image/*">
                        <small class="text-muted">Kosongkan jika tidak ingin mengganti gambar.</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Kegiatan / Ekskul</label>
                        <input type="text" name="nama_kegiatan" class="form-control" value="{{ old('nama_kegiatan', $kegiatan->nama_kegiatan) }}" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Hari</label>
                            <input type="text" name="hari" class="form-control" value="{{ old('hari', $kegiatan->hari) }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Waktu</label>
                            <input type="text" name="waktu" class="form-control" value="{{ old('waktu', $kegiatan->waktu) }}" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Pembina</label>
                        <input type="text" name="pembina" class="form-control" value="{{ old('pembina', $kegiatan->pembina) }}" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Deskripsi (Opsional)</label>
                        <textarea name="deskripsi" class="form-control" rows="3">{{ old('deskripsi', $kegiatan->deskripsi) }}</textarea>
                    </div>
                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('kegiatan.index') }}" class="btn btn-light border px-4">Kembali</a>
                        <button type="submit" class="btn btn-gold px-4">Update Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection