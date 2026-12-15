<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Kegiatan Ekstrakurikuler</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #333; padding: 8px; text-align: left; }
        th { background-color: #18181f; color: #f59e0b; }
        h2 { text-align: center; margin-bottom: 4px; color: #18181f; }
        p { text-align: center; margin-top: 0; color: #555; }
    </style>
</head>
<body>
    <h2>Laporan Data Kegiatan Ekstrakurikuler AKTIVA</h2>
    <p>Dicetak pada {{ date('d-m-Y H:i') }}</p>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Gambar</th>
                <th>Nama Kegiatan</th>
                <th>Hari</th>
                <th>Waktu</th>
                <th>Pembina</th>
            </tr>
        </thead>
        <tbody>
            @foreach($kegiatans as $item)
            <tr>
                <td>{{ $item->id_kegiatan }}</td>
                <td>
                    @if($item->gambar)
                        <img src="{{ str_starts_with($item->gambar, 'data:') ? $item->gambar : public_path('storage/' . $item->gambar) }}" width="60">
                    @endif
                </td>
                <td>{{ $item->nama_kegiatan }}</td>
                <td>{{ $item->hari }}</td>
                <td>{{ $item->waktu }}</td>
                <td>{{ $item->pembina }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>