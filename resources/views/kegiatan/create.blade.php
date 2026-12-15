@extends('layouts.app')
@section('title', 'Tambah Kegiatan Ekstrakurikuler')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-header text-white fw-bold py-3" style="background: #0b3b24; border-bottom: 3px solid #eab308;">
                Tambah Kegiatan Ekstrakurikuler
            </div>
            <div class="card-body p-4 bg-white">
                @if($errors->any())
                    <div class="alert alert-danger small">
                        <ul class="mb-0">@foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach</ul>
                    </div>
                @endif
                <form action="{{ route('kegiatan.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Gambar Kegiatan</label>
                        <input type="file" name="gambar" class="form-control" accept="image/*" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Kegiatan / Ekskul</label>
                        <input type="text" name="nama_kegiatan" class="form-control" value="{{ old('nama_kegiatan') }}" placeholder="Contoh: Pencak Silat / Basket / Paskibra / Pramuka" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Hari</label>
                            <input type="text" name="hari" class="form-control" value="{{ old('hari') }}" placeholder="Contoh: Sabtu" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Waktu</label>
                            <input type="text" name="waktu" class="form-control" value="{{ old('waktu') }}" placeholder="Contoh: 14:00 - 16:30 WIB" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Pembina</label>
                        <input type="text" name="pembina" class="form-control" value="{{ old('pembina') }}" placeholder="Nama pembina / pelatih" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Deskripsi (Opsional)</label>
                        <textarea name="deskripsi" class="form-control" rows="3" placeholder="Jelaskan detail kegiatan...">{{ old('deskripsi') }}</textarea>
                    </div>
                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('kegiatan.index') }}" class="btn btn-light border px-4">Kembali</a>
                        <button type="submit" class="btn btn-accent px-4">Simpan Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection